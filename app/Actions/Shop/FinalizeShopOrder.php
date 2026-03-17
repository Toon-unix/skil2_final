<?php

namespace App\Actions\Shop;

use App\Models\User;
use App\Models\UserProduct;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class FinalizeShopOrder
{
    /**
     * @param array<string, array<string, int|string|float|null>> $cart
     *
     * @throws ValidationException
     */
    public function execute(User $user, array $cart): void
    {
        if (empty($cart)) {
            throw ValidationException::withMessages([
                'cart' => 'Your cart is empty.',
            ]);
        }

        DB::transaction(function () use ($user, $cart): void {
            foreach ($cart as $line) {
                $quantity = (int) $line['quantity'];
                $productId = (int) $line['productId'];
                $productTypeId = (int) ($line['productTypeId'] ?? 0);
                $wareHouseId = (int) ($line['wareHouseId'] ?? 0);
                $farmerId = (int) $line['farmerId'];

                $offerRowsQuery = UserProduct::query()
                    ->join('products', 'products.productId', '=', 'user_products.productId')
                    ->where('user_products.userId', $farmerId)
                    ->where('isPurchase', false)
                    ->whereNull('purchaseDate')
                    ->select('user_products.userProductId', 'user_products.productId')
                    ->orderBy('products.dateBoughtIn')
                    ->orderBy('user_products.userProductId')
                    ->lockForUpdate()
                    ->limit($quantity);

                if ($productTypeId > 0 && $wareHouseId > 0) {
                    $offerRowsQuery
                        ->where('products.productTypeId', $productTypeId)
                        ->where('products.wareHouseId', $wareHouseId);
                } else {
                    $offerRowsQuery->where('user_products.productId', $productId);
                }

                $offerRows = $offerRowsQuery->get();
                $offerIds = $offerRows->pluck('userProductId');

                if ($offerIds->count() < $quantity) {
                    throw ValidationException::withMessages([
                        'cart' => 'Stock changed during checkout. Please refresh and try again.',
                    ]);
                }

                UserProduct::query()
                    ->whereIn('userProductId', $offerIds)
                    ->delete();

                $now = now();
                $purchaseRows = [];

                foreach ($offerRows as $offerRow) {
                    $purchaseRows[] = [
                        'purchaseDate' => $now->toDateString(),
                        'isPurchase' => true,
                        'userId' => $user->userId,
                        'productId' => (int) $offerRow->productId,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }

                UserProduct::query()->insert($purchaseRows);
            }
        });
    }
}
