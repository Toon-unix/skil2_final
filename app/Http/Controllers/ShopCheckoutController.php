<?php

namespace App\Http\Controllers;

use App\Actions\Shop\FinalizeShopOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\ValidationException;
use Laravel\Cashier\Cashier;

class ShopCheckoutController extends Controller
{
    public function success(Request $request, string $pendingId, FinalizeShopOrder $finalizeShopOrder): RedirectResponse
    {
        $user = $request->user();
        $sessionId = (string) $request->query('session_id', '');
        $pendingKey = $this->pendingKey($pendingId);
        $pendingCheckout = Session::get($pendingKey);

        if (! $user || ! $pendingCheckout || ($pendingCheckout['user_id'] ?? null) !== $user->userId) {
            return redirect()->route('shop.index')->with('shop_error', 'Checkout session is missing or expired.');
        }

        if ($sessionId === '') {
            return redirect()->route('shop.index')->with('shop_error', 'Missing Stripe session id.');
        }

        try {
            $stripeSession = Cashier::stripe()->checkout->sessions->retrieve($sessionId, []);
        } catch (\Throwable) {
            return redirect()->route('shop.index')->with('shop_error', 'Could not validate payment with Stripe.');
        }

        if (($stripeSession->metadata->pending_checkout_id ?? null) !== $pendingId) {
            return redirect()->route('shop.index')->with('shop_error', 'Checkout session does not match this order.');
        }

        if (($stripeSession->metadata->user_id ?? null) !== (string) $user->userId) {
            return redirect()->route('shop.index')->with('shop_error', 'Checkout session does not belong to this user.');
        }

        if (($stripeSession->payment_status ?? null) !== 'paid') {
            return redirect()->route('shop.index')->with('shop_error', 'Payment was not completed.');
        }

        if (Session::get($pendingKey.'.processed', false) === true) {
            return redirect()->route('shop.index')->with('shop_success', 'Payment already processed.');
        }

        try {
            $finalizeShopOrder->execute($user, (array) $pendingCheckout['cart']);
        } catch (ValidationException $exception) {
            return redirect()->route('shop.index')->withErrors($exception->errors())->with('shop_error', 'Order could not be finalized.');
        }

        Session::put($pendingKey.'.processed', true);
        Session::forget($pendingKey);
        Session::forget('shop.cart');

        return redirect()->route('shop.index')->with('shop_success', 'Payment successful. Your order has been completed.');
    }

    public function cancel(Request $request, string $pendingId): RedirectResponse
    {
        $pendingCheckout = Session::get($this->pendingKey($pendingId));

        if ($pendingCheckout && ($pendingCheckout['user_id'] ?? null) === $request->user()?->userId) {
            Session::forget($this->pendingKey($pendingId));
        }

        return redirect()->route('shop.index')->with('shop_error', 'Checkout was canceled.');
    }

    private function pendingKey(string $pendingId): string
    {
        return 'shop_pending_checkout.'.$pendingId;
    }
}
