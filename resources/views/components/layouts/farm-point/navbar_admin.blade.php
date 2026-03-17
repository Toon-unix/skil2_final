@auth()
    @if (auth()->user()->isAdmin)
        <flux:separator variant="subtle"/>
        <div class="flex flex-col-reverse">
            <flux:navlist.group expandable heading="Admin">
                <flux:navlist.item icon="chart-no-axes-gantt" href="{{ route('home') }}">Manage Users</flux:navlist.item>
                <flux:navlist.item icon="chart-no-axes-gantt" href="{{ route('home') }}">Manage Products</flux:navlist.item>
                <flux:navlist.item icon="chart-no-axes-gantt" href="{{ route('home') }}">Manage Warehouse</flux:navlist.item>
            </flux:navlist.group>
        </div>
    @endif
@endauth
