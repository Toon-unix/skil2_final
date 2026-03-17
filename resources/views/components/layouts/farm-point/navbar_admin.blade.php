@auth()
    @if (auth()->user()->isAdmin)
        <flux:separator variant="subtle"/>
        <flux:navlist variant="outline">
            <flux:navlist.group expandable heading="Admin">
                <flux:navlist.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>
                    Dashboard
                </flux:navlist.item>
                @if (\Illuminate\Support\Facades\Route::has('admin.manage_users'))
                    <flux:navlist.item icon="users" href="{{ route('admin.manage_users') }}" :current="request()->routeIs('admin.manage_users')" wire:navigate>
                        Manage Users
                    </flux:navlist.item>
                @endif
                @if (\Illuminate\Support\Facades\Route::has('admin.manage_products'))
                    <flux:navlist.item icon="archive-box" href="{{ route('admin.manage_products') }}" :current="request()->routeIs('admin.manage_products')" wire:navigate>
                        Manage Products
                    </flux:navlist.item>
                @endif
                @if (\Illuminate\Support\Facades\Route::has('admin.manage_warehouse'))
                    <flux:navlist.item icon="building-office" href="{{ route('admin.manage_warehouse') }}" :current="request()->routeIs('admin.manage_warehouse')" wire:navigate>
                        Manage Warehouse
                    </flux:navlist.item>
                @endif
            </flux:navlist.group>
        </flux:navlist>
    @endif
@endauth
