<?php

namespace App\Livewire\Shop;

use App\Models\Product;
use App\Models\UserProduct;
use App\Models\Warehouse;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Shop')]
class Index extends Component
{
    public ?int $selectedWarehouseId = null;

    public ?int $selectedProductId = null;

    /**
     * @var array<int, int>
     */
    public array $quantities = [];

    /**
     * @var array<string, array<string, int|string|float|null>>
     */
    public array $cart = [];

    public ?string $successMessage = null;

    public function updatedSelectedWarehouseId(): void
    {
        $this->selectedProductId = null;
        $this->quantities = [];
    }

    public function updatedSelectedProductId(): void
    {
        $this->quantities = [];
    }

    #[Computed]
    public function warehouses(): EloquentCollection
    {
        return Warehouse::query()
            ->orderBy('name')
            ->get();
    }

    #[Computed]
    public function products(): EloquentCollection
    {
        if (! $this->selectedWarehouseId) {
            return Product::query()->whereRaw('1 = 0')->get();
        }

        return Product::query()
            ->with('productType')
            ->where('wareHouseId', $this->selectedWarehouseId)
            ->whereHas('userProducts', function ($query): void {
                $query->where('isPurchase', false)
                    ->whereNull('purchaseDate')
                    ->whereHas('user', fn ($farmerQuery) => $farmerQuery->where('isFarmer', true));
            })
            ->orderBy('productId')
            ->get();
    }

    #[Computed]
    public function farmerOffers(): Collection
    {
        if (! $this->selectedProductId) {
            return collect();
        }

        return UserProduct::query()
            ->join('users', 'users.userId', '=', 'user_products.userId')
            ->join('products', 'products.productId', '=', 'user_products.productId')
            ->leftJoin('farms', 'farms.userId', '=', 'users.userId')
            ->where('user_products.productId', $this->selectedProductId)
            ->where('user_products.isPurchase', false)
            ->whereNull('user_products.purchaseDate')
            ->where('users.isFarmer', true)
            ->groupBy('user_products.userId', 'users.userName', 'farms.name')
            ->orderByRaw('MIN(products.dateBoughtIn) ASC')
            ->orderBy('users.userName')
            ->selectRaw('user_products.userId as farmerId')
            ->selectRaw('users.userName as farmerName')
            ->selectRaw('farms.name as farmName')
            ->selectRaw('COUNT(user_products.userProductId) as availableStock')
            ->selectRaw('MIN(products.dateBoughtIn) as earliestArrival')
            ->get()
            ->map(function ($row) {
                return [
                    'farmerId' => (int) $row->farmerId,
                    'farmerName' => (string) $row->farmerName,
                    'farmName' => $row->farmName ? (string) $row->farmName : null,
                    'availableStock' => (int) $row->availableStock,
                    'earliestArrival' => $row->earliestArrival,
                ];
            });
    }

    public function addToCart(int $farmerId): void
    {
        $this->resetErrorBag();
        $this->successMessage = null;

        if (! $this->selectedProductId) {
            $this->addError('cart', 'Kies eerst een product.');

            return;
        }

        $offer = $this->farmerOffers->firstWhere('farmerId', $farmerId);

        if (! $offer) {
            $this->addError('cart', 'Deze farmer aanbieding kon niet worden gevonden.');

            return;
        }

        $requestedQuantity = max(1, (int) ($this->quantities[$farmerId] ?? 1));
        $cartKey = $this->cartKey($this->selectedProductId, $farmerId);
        $alreadyInCart = (int) ($this->cart[$cartKey]['quantity'] ?? 0);
        $remainingStock = (int) $offer['availableStock'] - $alreadyInCart;

        if ($remainingStock <= 0) {
            $this->addError('cart', 'Er is geen extra stock meer beschikbaar voor deze farmer.');

            return;
        }

        if ($requestedQuantity > $remainingStock) {
            $this->addError('cart', 'Je kan maximaal '.$remainingStock.' extra stuks toevoegen voor deze farmer.');

            return;
        }

        $product = $this->products->firstWhere('productId', $this->selectedProductId);

        if (! $product) {
            $this->addError('cart', 'Product niet gevonden in dit warehouse.');

            return;
        }

        $this->cart[$cartKey] = [
            'farmerId' => $farmerId,
            'farmerName' => $offer['farmerName'],
            'farmName' => $offer['farmName'],
            'productId' => $product->productId,
            'productType' => $product->productType?->name,
            'productDescription' => $product->description,
            'unitPrice' => (float) $product->price,
            'quantity' => $alreadyInCart + $requestedQuantity,
            'earliestArrival' => $offer['earliestArrival'],
        ];

        $this->quantities[$farmerId] = 1;
        $this->successMessage = 'Product toegevoegd aan winkelmandje.';
    }

    public function removeFromCart(string $cartKey): void
    {
        unset($this->cart[$cartKey]);
        $this->successMessage = 'Item verwijderd uit winkelmandje.';
    }

    /**
     * @throws ValidationException
     */
    public function checkout(): void
    {
        $this->resetErrorBag();
        $this->successMessage = null;

        if (empty($this->cart)) {
            $this->addError('cart', 'Je winkelmandje is leeg.');

            return;
        }

        $user = Auth::user();

        if (! $user || ! $user->isClient()) {
            abort(403, 'Alleen clients mogen bestellingen plaatsen.');
        }

        DB::transaction(function (): void {
            foreach ($this->cart as $line) {
                $quantity = (int) $line['quantity'];
                $productId = (int) $line['productId'];
                $farmerId = (int) $line['farmerId'];

                $offerIds = UserProduct::query()
                    ->where('productId', $productId)
                    ->where('userId', $farmerId)
                    ->where('isPurchase', false)
                    ->whereNull('purchaseDate')
                    ->orderBy('userProductId')
                    ->lockForUpdate()
                    ->limit($quantity)
                    ->pluck('userProductId');

                if ($offerIds->count() < $quantity) {
                    throw ValidationException::withMessages([
                        'cart' => 'Stock gewijzigd tijdens afrekenen. Vernieuw en probeer opnieuw.',
                    ]);
                }

                UserProduct::query()
                    ->whereIn('userProductId', $offerIds)
                    ->delete();

                $now = now();
                $purchaseRows = [];

                for ($i = 0; $i < $quantity; $i++) {
                    $purchaseRows[] = [
                        'purchaseDate' => $now->toDateString(),
                        'isPurchase' => true,
                        'userId' => $user->userId,
                        'productId' => $productId,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }

                UserProduct::query()->insert($purchaseRows);
            }
        });

        $this->cart = [];
        $this->selectedProductId = null;
        $this->quantities = [];
        $this->successMessage = 'Betaling geslaagd. Je aankoop is geregistreerd.';
    }

    public function cartTotal(): float
    {
        return collect($this->cart)->sum(function (array $line): float {
            return (float) $line['unitPrice'] * (int) $line['quantity'];
        });
    }

    private function cartKey(int $productId, int $farmerId): string
    {
        return $productId.'-'.$farmerId;
    }

    public function render()
    {
        return view('livewire.shop.index');
    }
}
