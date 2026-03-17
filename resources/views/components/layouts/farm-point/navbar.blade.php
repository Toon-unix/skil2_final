<div>
    {{--    --}}{{-- only visible for guests --}}
    {{--    @guest--}}
    {{--        <flux:button.group id="auth-buttons">--}}
    {{--            <flux:button icon="user" href="{{ route('login') }}">Login</flux:button>--}}
    {{--            <flux:button icon="user-plus" href="{{ route('register') }}">Register</flux:button>--}}
    {{--        </flux:button.group>--}}
    {{--    @endguest--}}

    {{-- visible for all --}}
    {{--    <flux:navlist variant="outline">--}}
    {{--        <flux:navlist.item icon="disc-3" href="#">Shop</flux:navlist.item>--}}
    {{--        <flux:navlist.item icon="envelope" href="{{ route('contact') }}">Contact</flux:navlist.item>--}}
    {{--        <flux:navlist.item icon="shopping-cart" href="#">Basket</flux:navlist.item>--}}
    {{--    </flux:navlist>--}}

    {{-- only visible for authenticated users --}}
    @auth
        <flux:navlist variant="outline">
            <flux:navlist.item icon="shopping-bag" href="{{ route('shop.index') }}">Shop</flux:navlist.item>
            <flux:navlist.item icon="home" href="{{ route('dashboard') }}">Dashboard</flux:navlist.item>
        </flux:navlist>
        {{-- only visible for site administartors --}}
        @if (auth()->user()->isAdmin)
            <flux:separator variant="subtle"/>
            <flux:navlist.group expandable heading="Admin">
                @if (\Illuminate\Support\Facades\Route::has('admin.manage_users'))
                    <flux:navlist.item href="{{ route('admin.manage_users') }}">Manage Users</flux:navlist.item>
                @endif
                @if (\Illuminate\Support\Facades\Route::has('admin.manage_products'))
                    <flux:navlist.item href="{{ route('admin.manage_products') }}">Manage Products</flux:navlist.item>
                @endif
                @if (\Illuminate\Support\Facades\Route::has('admin.manage_warehouse'))
                    <flux:navlist.item href="{{ route('admin.manage_warehouse') }}">Manage Warehouse</flux:navlist.item>
                @endif
            </flux:navlist.group>
        @endif
    @endauth

</div>
