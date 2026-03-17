<?php

namespace App\Livewire\Shop;

use App\Models\Product;
use App\Models\ProductType;
use App\Models\UserProduct;
use App\Models\WareHouse;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Laravel\Cashier\Cashier;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Title('Shop')]
class Index extends Component
{
    #[Url(as: 'cart', history: true)]
    public bool $showCart = false;

    #[Url(as: 'warehouse', history: true)]
    public ?int $selectedWarehouseId = null;

    #[Url(as: 'product', history: true)]
    public ?int $selectedProductId = null;

    public string $warehouseSearch = '';

    public string $productSearch = '';

    public string $appliedProductSearch = '';

    public string $sortBy = 'recommended';

    public ?int $productTypeFilterId = null;

    /**
     * @var array<int, int>
     */
    public array $quantities = [];

    /**
     * @var array<string, array<string, int|string|float|null>>
     */
    public array $cart = [];

    /**
     * @var array<int, bool>
     */
    public array $expandedFarmerInfo = [];

    public ?string $successMessage = null;

    public function mount(): void
    {
        $this->cart = $this->mergeCartLines($this->storedCart());

        if (session()->has('shop_success')) {
            $this->clearCartState();
        }

        $this->normalizeSelections();
        $this->synchronizeCartWithStock(false);
    }

    public function hydrate(): void
    {
        $this->normalizeSelections();
        $this->cart = $this->mergeCartLines($this->cart);

        if (! empty($this->cart)) {
            $this->synchronizeCartWithStock(false);
        }
    }

    public function updatedSelectedWarehouseId(): void
    {
        $this->selectedProductId = null;
        $this->quantities = [];
        $this->productSearch = '';
        $this->appliedProductSearch = '';
        $this->sortBy = 'recommended';
        $this->productTypeFilterId = null;
        $this->expandedFarmerInfo = [];

        $this->normalizeSelections();
    }

    public function selectWarehouse(int $warehouseId): void
    {
        $this->selectedWarehouseId = $warehouseId;
        $this->selectedProductId = null;
        $this->quantities = [];
        $this->productSearch = '';
        $this->appliedProductSearch = '';
        $this->sortBy = 'recommended';
        $this->productTypeFilterId = null;
        $this->expandedFarmerInfo = [];

        $this->normalizeSelections();
    }

    public function updatedSelectedProductId(): void
    {
        $this->quantities = [];
        $this->expandedFarmerInfo = [];

        $this->normalizeSelections();
    }

    public function selectProduct(int $productId): void
    {
        $this->selectedProductId = $productId;
        $this->quantities = [];
        $this->expandedFarmerInfo = [];

        $this->normalizeSelections();
    }

    public function applyProductSearch(): void
    {
        $this->appliedProductSearch = trim($this->productSearch);
        $this->selectedProductId = null;
        $this->quantities = [];
        $this->expandedFarmerInfo = [];
    }

    public function updatedProductSearch(): void
    {
        $this->appliedProductSearch = trim($this->productSearch);
        $this->selectedProductId = null;
        $this->quantities = [];
        $this->expandedFarmerInfo = [];
    }

    public function setSort(string $sortBy): void
    {
        $allowed = ['recommended', 'price_low_high', 'price_high_low', 'arrival_soonest'];

        if (! in_array($sortBy, $allowed, true)) {
            return;
        }

        $this->sortBy = $sortBy;
    }

    public function selectProductType(?int $productTypeId): void
    {
        $this->productTypeFilterId = $productTypeId;
        $this->selectedProductId = null;
        $this->quantities = [];
        $this->expandedFarmerInfo = [];
    }

    public function clearProductSearch(): void
    {
        $this->productSearch = '';
        $this->appliedProductSearch = '';
        $this->productTypeFilterId = null;
        $this->sortBy = 'recommended';
        $this->selectedProductId = null;
        $this->quantities = [];
        $this->expandedFarmerInfo = [];
    }

    public function goBackToWarehouses(): void
    {
        $this->selectedWarehouseId = null;
        $this->selectedProductId = null;
        $this->productSearch = '';
        $this->appliedProductSearch = '';
        $this->sortBy = 'recommended';
        $this->productTypeFilterId = null;
        $this->quantities = [];
        $this->expandedFarmerInfo = [];

        $this->normalizeSelections();
    }

    public function goBackToProducts(): void
    {
        $this->selectedProductId = null;
        $this->quantities = [];
        $this->expandedFarmerInfo = [];

        $this->normalizeSelections();
    }

    public function toggleFarmerInfo(int $farmerId): void
    {
        $this->expandedFarmerInfo[$farmerId] = ! ($this->expandedFarmerInfo[$farmerId] ?? false);
    }

    public function decreaseQuantity(int $productId, int $farmerId): void
    {
        $key = $this->quantityKey($productId, $farmerId);
        $current = (int) ($this->quantities[$key] ?? 1);

        $this->quantities[$key] = max(1, $current - 1);
    }

    public function increaseQuantity(int $productId, int $farmerId, int $availableStock): void
    {
        $key = $this->quantityKey($productId, $farmerId);
        $current = (int) ($this->quantities[$key] ?? 1);

        $this->quantities[$key] = min(max(1, $availableStock), $current + 1);
    }

    public function setQuantity(int $productId, int $farmerId, int $availableStock, mixed $value): void
    {
        $key = $this->quantityKey($productId, $farmerId);
        $quantity = max(1, min(max(1, $availableStock), (int) $value));

        $this->quantities[$key] = $quantity;
    }

    #[Computed]
    public function warehouses(): EloquentCollection
    {
        $query = WareHouse::query()
            ->whereHas('products', function ($productQuery): void {
                $productQuery->whereHas('userProducts', function ($offerQuery): void {
                    $offerQuery->where('isPurchase', false)
                        ->whereNull('purchaseDate')
                        ->whereHas('user', fn ($farmerQuery) => $farmerQuery->where('isFarmer', true));
                });
            })
            ->withCount([
                'products as available_products_count' => function ($productQuery): void {
                    $productQuery->whereHas('userProducts', function ($offerQuery): void {
                        $offerQuery->where('isPurchase', false)
                            ->whereNull('purchaseDate')
                            ->whereHas('user', fn ($farmerQuery) => $farmerQuery->where('isFarmer', true));
                    });
                },
            ]);

        if (trim($this->warehouseSearch) !== '') {
            $search = '%'.trim($this->warehouseSearch).'%';
            $query->where(function ($warehouseQuery) use ($search): void {
                $warehouseQuery
                    ->where('name', 'like', $search)
                    ->orWhere('location', 'like', $search);
            });
        }

        return $query->orderBy('name')->get();
    }

    #[Computed]
    public function products(): EloquentCollection
    {
        if (! $this->selectedWarehouseId) {
            return Product::query()->whereRaw('1 = 0')->get();
        }

        $query = Product::query()
            ->with('productType')
            ->where('wareHouseId', $this->selectedWarehouseId)
            ->whereHas('userProducts', function ($query): void {
                $query->where('isPurchase', false)
                    ->whereNull('purchaseDate')
                    ->whereHas('user', fn ($farmerQuery) => $farmerQuery->where('isFarmer', true));
            })
            ->orderBy('productId');

        if (trim($this->appliedProductSearch) !== '') {
            $search = '%'.trim($this->appliedProductSearch).'%';
            $query->where(function ($productQuery) use ($search): void {
                $productQuery
                    ->where('description', 'like', $search)
                    ->orWhereHas('productType', fn ($typeQuery) => $typeQuery->where('name', 'like', $search));
            });
        }

        if ($this->productTypeFilterId) {
            $query->where('productTypeId', $this->productTypeFilterId);
        }

        if ($this->sortBy === 'price_low_high') {
            $query->orderBy('price');
        } elseif ($this->sortBy === 'price_high_low') {
            $query->orderByDesc('price');
        } elseif ($this->sortBy === 'arrival_soonest') {
            $query->orderByRaw('CASE WHEN dateBoughtIn IS NULL THEN 1 ELSE 0 END')
                ->orderBy('dateBoughtIn');
        }

        $products = $query->get();

        $minPricesByType = $products
            ->groupBy(fn (Product $product) => (int) $product->productTypeId)
            ->map(fn (Collection $rows): float => (float) $rows->min('price'));

        /** @var EloquentCollection $uniqueProducts */
        $uniqueProducts = $products
            ->unique(fn (Product $product) => (int) $product->productTypeId)
            ->values();

        $uniqueProducts->each(function (Product $product) use ($minPricesByType): void {
            $product->setAttribute('displayPrice', (float) ($minPricesByType->get((int) $product->productTypeId) ?? $product->price));
        });

        return $uniqueProducts;
    }

    #[Computed]
    public function productTypes(): EloquentCollection
    {
        if (! $this->selectedWarehouseId) {
            return ProductType::query()->whereRaw('1 = 0')->get();
        }

        return ProductType::query()
            ->whereHas('products', function ($productQuery): void {
                $productQuery
                    ->where('wareHouseId', $this->selectedWarehouseId)
                    ->whereHas('userProducts', function ($offerQuery): void {
                        $offerQuery->where('isPurchase', false)
                            ->whereNull('purchaseDate')
                            ->whereHas('user', fn ($farmerQuery) => $farmerQuery->where('isFarmer', true));
                    });
            })
            ->orderBy('name')
            ->get();
    }

    #[Computed]
    public function selectedWarehouse(): ?Warehouse
    {
        if (! $this->selectedWarehouseId) {
            return null;
        }

        return WareHouse::query()
            ->whereKey($this->selectedWarehouseId)
            ->whereHas('products', function ($productQuery): void {
                $productQuery->whereHas('userProducts', function ($offerQuery): void {
                    $offerQuery->where('isPurchase', false)
                        ->whereNull('purchaseDate')
                        ->whereHas('user', fn ($farmerQuery) => $farmerQuery->where('isFarmer', true));
                });
            })
            ->first();
    }

    #[Computed]
    public function selectedProduct(): ?Product
    {
        if (! $this->selectedProductId) {
            return null;
        }

        return Product::query()
            ->with('productType')
            ->whereKey($this->selectedProductId)
            ->when($this->selectedWarehouseId, fn ($query) => $query->where('wareHouseId', $this->selectedWarehouseId))
            ->first();
    }

    #[Computed]
    public function farmerOffers(): Collection
    {
        if (! $this->selectedProductId) {
            return collect();
        }

        $selectedProduct = $this->selectedProduct;

        if (! $selectedProduct) {
            return collect();
        }

        return UserProduct::query()
            ->join('users', 'users.userId', '=', 'user_products.userId')
            ->join('products', 'products.productId', '=', 'user_products.productId')
            ->leftJoinSub(
                DB::table('farms as farms_source')
                    ->select('farms_source.userId', DB::raw('MIN(farms_source.farmId) as farmId'))
                    ->groupBy('farms_source.userId'),
                'farm_pick',
                fn ($join) => $join->on('farm_pick.userId', '=', 'users.userId')
            )
            ->leftJoin('farms', 'farms.farmId', '=', 'farm_pick.farmId')
            ->where('products.productTypeId', $selectedProduct->productTypeId)
            ->where('products.wareHouseId', $selectedProduct->wareHouseId)
            ->where('user_products.isPurchase', false)
            ->whereNull('user_products.purchaseDate')
            ->where('users.isFarmer', true)
            ->groupBy('user_products.userId', 'users.userName', 'farms.name', 'farms.description', 'farms.image')
            ->orderByRaw('MIN(products.dateBoughtIn) ASC')
            ->orderBy('users.userName')
            ->selectRaw('user_products.userId as farmerId')
            ->selectRaw('users.userName as farmerName')
            ->selectRaw('farms.name as farmName')
            ->selectRaw('farms.description as farmDescription')
            ->selectRaw('farms.image as farmImage')
            ->selectRaw('COUNT(user_products.userProductId) as availableStock')
            ->selectRaw('MIN(products.dateBoughtIn) as earliestArrival')
            ->selectRaw('MIN(products.price) as unitPrice')
            ->get()
            ->map(function ($row) use ($selectedProduct) {
                $availableStock = (int) $row->availableStock;
                $inCart = (int) collect($this->cart)
                    ->filter(function (array $line) use ($selectedProduct, $row): bool {
                        return (int) ($line['farmerId'] ?? 0) === (int) $row->farmerId
                            && (int) ($line['productTypeId'] ?? 0) === (int) $selectedProduct->productTypeId
                            && (int) ($line['wareHouseId'] ?? 0) === (int) $selectedProduct->wareHouseId;
                    })
                    ->sum(fn (array $line): int => (int) ($line['quantity'] ?? 0));
                $remainingStock = max(0, $availableStock - $inCart);

                return [
                    'farmerId' => (int) $row->farmerId,
                    'farmerName' => (string) $row->farmerName,
                    'farmName' => $row->farmName ? (string) $row->farmName : null,
                    'farmDescription' => $row->farmDescription ? (string) $row->farmDescription : null,
                    'farmImage' => $row->farmImage ? (string) $row->farmImage : null,
                    'availableStock' => $availableStock,
                    'cartQuantity' => $inCart,
                    'remainingStock' => $remainingStock,
                    'earliestArrival' => $row->earliestArrival,
                    'unitPrice' => (float) ($row->unitPrice ?? 0),
                ];
            });
    }

    public function selectedProductDisplayPrice(): float
    {
        $offerPrice = (float) ($this->farmerOffers->min('unitPrice') ?? 0);

        if ($offerPrice > 0) {
            return $offerPrice;
        }

        return (float) ($this->selectedProduct?->price ?? 0);
    }

    public function addToCart(int $farmerId): void
    {
        $this->resetErrorBag();
        $this->successMessage = null;
        $this->normalizeSelections();
        $this->synchronizeCartWithStock();

        if (! $this->selectedProductId) {
            $this->addError('cart', 'Please select a product first.');

            return;
        }

        $offer = $this->farmerOffers->firstWhere('farmerId', $farmerId);

        if (! $offer) {
            if ($selectedProduct = $this->selectedProduct) {
                $staleKey = $this->cartKey((int) $selectedProduct->wareHouseId, (int) $selectedProduct->productTypeId, $farmerId);

                if (isset($this->cart[$staleKey])) {
                    unset($this->cart[$staleKey]);
                    $this->storeCart();
                    $this->addError('cart', 'This item was removed from your cart because it is out of stock.');

                    return;
                }
            }

            $this->addError('cart', 'This farmer offer could not be found.');

            return;
        }

        $selectedProduct = $this->selectedProduct;

        if (! $selectedProduct) {
            $this->addError('cart', 'Product context is missing. Please select the product again.');

            return;
        }

        $quantityKey = $this->quantityKey((int) $selectedProduct->productId, $farmerId);
        $requestedQuantity = max(1, (int) ($this->quantities[$quantityKey] ?? 1));
        $cartKey = $this->cartKey((int) $selectedProduct->wareHouseId, (int) $selectedProduct->productTypeId, $farmerId);
        $alreadyInCart = (int) ($this->cart[$cartKey]['quantity'] ?? 0);
        $remainingStock = (int) $offer['availableStock'] - $alreadyInCart;

        if ($remainingStock <= 0) {
            if ((int) $offer['availableStock'] <= 0 && isset($this->cart[$cartKey])) {
                unset($this->cart[$cartKey]);
                $this->storeCart();
                $this->addError('cart', 'This item was removed from your cart because it is out of stock.');

                return;
            }

            $this->addError('cart', 'No additional stock is available from this farmer.');

            return;
        }

        if ($requestedQuantity > $remainingStock) {
            $this->addError('cart', 'You can add up to '.$remainingStock.' more units from this farmer.');

            return;
        }

        $this->cart[$cartKey] = [
            'farmerId' => $farmerId,
            'farmerName' => $offer['farmerName'],
            'farmName' => $offer['farmName'],
            'productId' => (int) $selectedProduct->productId,
            'productTypeId' => (int) $selectedProduct->productTypeId,
            'wareHouseId' => (int) $selectedProduct->wareHouseId,
            'productType' => $selectedProduct->productType?->name,
            'productDescription' => $selectedProduct->description,
            'productImage' => $selectedProduct->image_url,
            'unitPrice' => (float) ($offer['unitPrice'] ?? $selectedProduct->price),
            'quantity' => $alreadyInCart + $requestedQuantity,
            'earliestArrival' => $offer['earliestArrival'],
        ];

        $this->quantities[$quantityKey] = 1;
        $this->successMessage = 'Product added to cart.';
        $this->showCart = true;
        $this->storeCart();
    }

    public function removeFromCart(string $cartKey): void
    {
        unset($this->cart[$cartKey]);
        $this->successMessage = 'Item removed from cart.';
        $this->storeCart();
    }

    public function increaseCartLineQuantity(string $cartKey): void
    {
        if (! isset($this->cart[$cartKey])) {
            return;
        }

        $line = $this->cart[$cartKey];
        $currentQuantity = max(1, (int) ($line['quantity'] ?? 1));
        $availableStock = $this->availableStockForLine($line);

        if ($availableStock <= 0) {
            unset($this->cart[$cartKey]);
            $this->storeCart();
            $this->addError('cart', 'This item was removed from your cart because it is out of stock.');

            return;
        }

        if ($availableStock <= $currentQuantity) {
            $this->addError('cart', 'You cannot add more of this item because stock is limited.');

            return;
        }

        $this->cart[$cartKey]['quantity'] = $currentQuantity + 1;
        $this->storeCart();
    }

    public function decreaseCartLineQuantity(string $cartKey): void
    {
        if (! isset($this->cart[$cartKey])) {
            return;
        }

        $currentQuantity = max(1, (int) ($this->cart[$cartKey]['quantity'] ?? 1));

        if ($currentQuantity <= 1) {
            unset($this->cart[$cartKey]);
            $this->successMessage = 'Item removed from cart.';
            $this->storeCart();

            return;
        }

        $this->cart[$cartKey]['quantity'] = $currentQuantity - 1;
        $this->storeCart();
    }

    public function openCart(): void
    {
        $this->synchronizeCartWithStock();
        $this->showCart = true;
    }

    public function closeCart(): void
    {
        $this->showCart = false;
    }

    public function toggleCart(): void
    {
        if (! $this->showCart) {
            $this->synchronizeCartWithStock();
        }

        $this->showCart = ! $this->showCart;
    }

    /**
     * @throws ValidationException
     */
    public function checkout(): void
    {
        $this->resetErrorBag();
        $this->successMessage = null;
        $this->normalizeSelections();
        $this->synchronizeCartWithStock();

        if (empty($this->cart)) {
            $this->addError('cart', 'Your cart is empty.');

            return;
        }

        $user = Auth::user();

        if (! $user || ! $user->isClient()) {
            abort(403, 'Only clients can place orders.');
        }

        if (blank(config('services.stripe.key')) || blank(config('services.stripe.secret'))) {
            $this->addError('cart', 'Stripe is not configured. Set STRIPE_KEY and STRIPE_SECRET in your .env file.');

            return;
        }

        $pendingId = (string) Str::uuid();

        Session::put('shop_pending_checkout.'.$pendingId, [
            'user_id' => $user->userId,
            'cart' => $this->cart,
            'processed' => false,
        ]);

        $lineItems = collect($this->cart)
            ->map(function (array $line): array {
                $amountInCents = (int) round(((float) $line['unitPrice']) * 100);

                return [
                    'price_data' => [
                        'currency' => 'eur',
                        'product_data' => [
                            'name' => (string) ($line['productType'] ?? 'Product'),
                            'description' => 'Sold by '.(string) ($line['farmerName'] ?? 'Farmer'),
                        ],
                        'unit_amount' => max($amountInCents, 1),
                    ],
                    'quantity' => max(1, (int) ($line['quantity'] ?? 1)),
                ];
            })
            ->values()
            ->all();

        try {
            $checkoutSession = Cashier::stripe()->checkout->sessions->create([
                'mode' => 'payment',
                'customer_email' => (string) $user->email,
                'line_items' => $lineItems,
                'success_url' => route('shop.checkout.success', ['pendingId' => $pendingId]).'?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('shop.checkout.cancel', ['pendingId' => $pendingId]),
                'metadata' => [
                    'pending_checkout_id' => $pendingId,
                    'user_id' => (string) $user->userId,
                ],
            ]);
        } catch (\Throwable) {
            Session::forget('shop_pending_checkout.'.$pendingId);
            $this->addError('cart', 'Unable to start Stripe checkout. Please try again.');

            return;
        }

        $this->redirect((string) $checkoutSession->url, navigate: false);
    }

    public function cartTotal(): float
    {
        return collect($this->cart)->sum(function (array $line): float {
            return (float) $line['unitPrice'] * (int) $line['quantity'];
        });
    }

    public function cartItemCount(): int
    {
        return (int) collect($this->cart)->sum(function (array $line): int {
            return (int) ($line['quantity'] ?? 0);
        });
    }

    private function cartKey(int $warehouseId, int $productTypeId, int $farmerId): string
    {
        return $warehouseId.'-'.$productTypeId.'-'.$farmerId;
    }

    private function quantityKey(int $productId, int $farmerId): string
    {
        return $productId.'-'.$farmerId;
    }

    private function storedCart(): array
    {
        $cart = Session::get('shop.cart', []);

        return is_array($cart) ? $cart : [];
    }

    private function storeCart(): void
    {
        $this->cart = $this->mergeCartLines($this->cart);
        Session::put('shop.cart', $this->cart);
    }

    private function clearCartState(): void
    {
        $this->cart = [];
        $this->showCart = false;

        Session::forget('shop.cart');
    }

    private function normalizeSelections(): void
    {
        if ($this->selectedWarehouseId && ! $this->selectedWarehouse) {
            $this->selectedWarehouseId = null;
            $this->selectedProductId = null;
        }

        if ($this->selectedProductId && ! $this->selectedProduct) {
            $this->selectedProductId = null;
        }

        if ($this->selectedProductId && $this->farmerOffers->isEmpty()) {
            $this->selectedProductId = null;
            $this->quantities = [];
            $this->expandedFarmerInfo = [];
        }
    }

    private function availableStockForLine(array $line): int
    {
        $query = UserProduct::query()
            ->join('products', 'products.productId', '=', 'user_products.productId')
            ->where('user_products.userId', (int) ($line['farmerId'] ?? 0))
            ->where('isPurchase', false)
            ->whereNull('purchaseDate');

        $productTypeId = (int) ($line['productTypeId'] ?? 0);
        $warehouseId = (int) ($line['wareHouseId'] ?? 0);

        if ($productTypeId > 0 && $warehouseId > 0) {
            $query
                ->where('products.productTypeId', $productTypeId)
                ->where('products.wareHouseId', $warehouseId);
        } else {
            $query->where('user_products.productId', (int) ($line['productId'] ?? 0));
        }

        return (int) $query->count();
    }

    private function synchronizeCartWithStock(bool $notify = true): void
    {
        if (empty($this->cart)) {
            $this->storeCart();

            return;
        }

        $this->cart = $this->mergeCartLines($this->cart);

        $bulkStockMap = $this->availableStockMapForCartLines($this->cart);

        $updatedCart = [];
        $cartChanged = false;

        foreach ($this->cart as $cartKey => $line) {
            $stockKey = $this->stockMapKeyFromLine($line);
            $currentStock = $stockKey !== null
                ? (int) ($bulkStockMap[$stockKey] ?? 0)
                : $this->availableStockForLine($line);

            if ($currentStock <= 0) {
                $cartChanged = true;
                continue;
            }

            $requestedQuantity = max(1, (int) ($line['quantity'] ?? 1));
            $line['quantity'] = min($requestedQuantity, $currentStock);

            if ((int) $line['quantity'] !== $requestedQuantity) {
                $cartChanged = true;
            }

            $updatedCart[$cartKey] = $line;
        }

        $this->cart = $updatedCart;
        $this->storeCart();

        if ($cartChanged && $notify) {
            $this->successMessage = 'Cart quantities were updated to match current stock.';
        }
    }

    /**
     * @param array<string, array<string, int|string|float|null>> $cartLines
     * @return array<string, array<string, int|string|float|null>>
     */
    private function mergeCartLines(array $cartLines): array
    {
        if (empty($cartLines)) {
            return [];
        }

        $productIds = collect($cartLines)
            ->map(fn (array $line): int => (int) ($line['productId'] ?? 0))
            ->filter(fn (int $id): bool => $id > 0)
            ->unique()
            ->values();

        $productsById = Product::query()
            ->whereIn('productId', $productIds)
            ->get(['productId', 'productTypeId', 'wareHouseId'])
            ->keyBy('productId');

        $merged = [];

        foreach ($cartLines as $originalKey => $line) {
            $normalizedKey = $this->normalizedCartKeyForLine($line, $productsById) ?? $originalKey;
            $quantity = max(1, (int) ($line['quantity'] ?? 1));

            if (isset($merged[$normalizedKey])) {
                $merged[$normalizedKey]['quantity'] = (int) ($merged[$normalizedKey]['quantity'] ?? 1) + $quantity;
                continue;
            }

            $line['quantity'] = $quantity;
            $merged[$normalizedKey] = $line;
        }

        return $merged;
    }

    /**
     * @param array<string, int|string|float|null> $line
     */
    private function normalizedCartKeyForLine(array &$line, EloquentCollection $productsById): ?string
    {
        $farmerId = (int) ($line['farmerId'] ?? 0);
        $productTypeId = (int) ($line['productTypeId'] ?? 0);
        $warehouseId = (int) ($line['wareHouseId'] ?? 0);

        if (($productTypeId <= 0 || $warehouseId <= 0) && (int) ($line['productId'] ?? 0) > 0) {
            $product = $productsById->get((int) $line['productId']);

            if ($product) {
                $productTypeId = (int) $product->productTypeId;
                $warehouseId = (int) $product->wareHouseId;
                $line['productTypeId'] = $productTypeId;
                $line['wareHouseId'] = $warehouseId;
            }
        }

        if ($farmerId <= 0 || $productTypeId <= 0 || $warehouseId <= 0) {
            return null;
        }

        return $this->cartKey($warehouseId, $productTypeId, $farmerId);
    }

    /**
     * @param array<string, array<string, int|string|float|null>> $cartLines
     * @return array<string, int>
     */
    private function availableStockMapForCartLines(array $cartLines): array
    {
        $triples = collect($cartLines)
            ->map(function (array $line): ?array {
                $farmerId = (int) ($line['farmerId'] ?? 0);
                $productTypeId = (int) ($line['productTypeId'] ?? 0);
                $warehouseId = (int) ($line['wareHouseId'] ?? 0);

                if ($farmerId <= 0 || $productTypeId <= 0 || $warehouseId <= 0) {
                    return null;
                }

                return [
                    'farmerId' => $farmerId,
                    'productTypeId' => $productTypeId,
                    'wareHouseId' => $warehouseId,
                ];
            })
            ->filter()
            ->unique(fn (array $triple) => $triple['farmerId'].'-'.$triple['productTypeId'].'-'.$triple['wareHouseId'])
            ->values();

        if ($triples->isEmpty()) {
            return [];
        }

        $rows = UserProduct::query()
            ->join('products', 'products.productId', '=', 'user_products.productId')
            ->where('user_products.isPurchase', false)
            ->whereNull('user_products.purchaseDate')
            ->where(function ($query) use ($triples): void {
                foreach ($triples as $triple) {
                    $query->orWhere(function ($inner) use ($triple): void {
                        $inner->where('user_products.userId', $triple['farmerId'])
                            ->where('products.productTypeId', $triple['productTypeId'])
                            ->where('products.wareHouseId', $triple['wareHouseId']);
                    });
                }
            })
            ->groupBy('user_products.userId', 'products.productTypeId', 'products.wareHouseId')
            ->selectRaw('user_products.userId as farmerId')
            ->selectRaw('products.productTypeId as productTypeId')
            ->selectRaw('products.wareHouseId as wareHouseId')
            ->selectRaw('COUNT(user_products.userProductId) as availableStock')
            ->get();

        $map = [];

        foreach ($rows as $row) {
            $key = $row->farmerId.'-'.$row->productTypeId.'-'.$row->wareHouseId;
            $map[$key] = (int) $row->availableStock;
        }

        return $map;
    }

    private function stockMapKeyFromLine(array $line): ?string
    {
        $farmerId = (int) ($line['farmerId'] ?? 0);
        $productTypeId = (int) ($line['productTypeId'] ?? 0);
        $warehouseId = (int) ($line['wareHouseId'] ?? 0);

        if ($farmerId <= 0 || $productTypeId <= 0 || $warehouseId <= 0) {
            return null;
        }

        return $farmerId.'-'.$productTypeId.'-'.$warehouseId;
    }

    public function render()
    {
        return view('livewire.shop.index');
    }
}
