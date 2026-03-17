@auth()
    @if (auth()->user()->isAdmin)
        <flux:separator variant="subtle"/>
        <div class="flex flex-col-reverse">
            <flux:navlist.group expandable heading="Admin">
                <flux:navlist.item icon="users" href="{{ route('users.index') }}">Manage Users</flux:navlist.item>
                <flux:navlist.item icon="home-modern" href="{{ route('farms.index') }}">Manage Farms</flux:navlist.item>
                <flux:navlist.item icon="archive-box" href="{{ route('products.index') }}">Manage Products</flux:navlist.item>
                <flux:navlist.item icon="building-storefront" href="{{ route('warehouses.index') }}">Manage Warehouses</flux:navlist.item>
            </flux:navlist.group>
        </div>
    @endif
@endauth
