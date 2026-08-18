    
    <div class="sidebar p-3">

        <h4 class="text-center mb-4">Vehicle Admin</h4>

        <a href="{{ route('admin.dashboard') }}" class="fw-semibold {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fa fa-home"></i> Dashboard
        </a>

        <a href="{{ route('admin.users.index') }}" class="fw-semibold {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <i class="fa fa-car"></i>Manage User
        </a>
        <a href="{{ route('admin.vehicles.index') }}" class="fw-semibold {{ request()->routeIs('admin.vehicles.*') ? 'active' : '' }}">
            <i class="fa fa-car"></i>Manage Vehicles
        </a>

        <a href="{{ route('admin.services.index') }}" class="fw-semibold {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
            <i class="fa fa-tools"></i>Manage Services
        </a>
        <a href="{{ route('admin.expenses.index') }}" class=" fw-semibold {{ request()->routeIs('admin.expenses.*') ? 'active' : '' }}">
            <i class="fa fa-money-bill"></i>Manage Expenses</a>
        
            <a href="{{route('admin.reminders.index')}}" class="fw-semibold {{ request()->routeIs('admin.reminders.*') ? 'active' : '' }}"><i class="fa fa-bell"></i>Manage Reminders</a>

        <hr>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn fw-semibold btn-danger w-100">Logout</button>
        </form>
    </div>
