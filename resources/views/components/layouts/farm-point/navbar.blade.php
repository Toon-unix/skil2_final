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
            <flux:navlist.item icon="list-bullet" href="{{ route('home') }}">Shop</flux:navlist.item>
        </flux:navlist>
        {{-- only visible for site administartors --}}
{{--        @if (auth()->user()->isAdmin)--}}
{{--            <flux:separator variant="subtle"/>--}}
{{--            <flux:navlist.group expandable heading="Admin">--}}
{{--                <flux:navlist.item href="{{ route('home') }}">Manage Users</flux:navlist.item>--}}
{{--                <flux:navlist.item href="{{ route('home') }}">Manage Products</flux:navlist.item>--}}
{{--                <flux:navlist.item href="{{ route('home') }}">Manage Warehouse</flux:navlist.item>--}}
{{--            </flux:navlist.group>--}}
{{--        @endif--}}
    @endauth
</div>
