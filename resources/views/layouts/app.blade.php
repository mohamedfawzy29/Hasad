<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EcoGarden System</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="app-container">
        @auth
        <aside class="sidebar">
            <div class="sidebar-logo" style="display: flex; align-items: center; gap: 0.75rem; justify-content: flex-start; padding: 0 1rem;">
                <div style="background: var(--accent-emerald); width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 1.25rem; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);">
                    🌿
                </div>
                <span style="background: linear-gradient(to right, #ffffff, var(--accent-emerald)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-weight: 800; letter-spacing: -0.5px;">EcoGarden</span>
            </div>
            <nav class="sidebar-nav" style="flex: 1;">
                @if(auth()->user()->role === 'admin')
                    <div style="color: var(--text-secondary); font-size: 0.75rem; text-transform: uppercase; font-weight: 700; margin-top: 1.5rem; padding: 0 1rem; margin-bottom: 0.5rem; opacity: 0.6;">Admin Panel</div>
                    <a href="{{ route('admin.invoices.index') }}" class="nav-item {{ request()->routeIs('admin.invoices.*') ? 'active' : '' }}"><i class="fas fa-file-invoice"></i> Invoices</a>
                    <a href="{{ route('admin.plots.index') }}" class="nav-item {{ request()->routeIs('admin.plots.*') ? 'active' : '' }}"><i class="fas fa-map"></i> Plots</a>
                    <a href="{{ route('admin.users.index') }}" class="nav-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"><i class="fas fa-users"></i> Users</a>
                    <a href="{{ route('admin.shifts.index') }}" class="nav-item {{ request()->routeIs('admin.shifts.*') ? 'active' : '' }}"><i class="fas fa-calendar-alt"></i> Shifts</a>
                    <a href="{{ route('admin.requests.index') }}" class="nav-item {{ request()->routeIs('admin.requests.*') ? 'active' : '' }}"><i class="fas fa-clipboard-list"></i> Requests</a>
                    <a href="{{ route('admin.reports.index') }}" class="nav-item {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}"><i class="fas fa-chart-bar"></i> Activity Reports</a>
                @endif

                @if(auth()->user()->role === 'manager')
                    @php $specialty = auth()->user()->manager->specialty ?? ''; @endphp
                    <div style="color: var(--text-secondary); font-size: 0.75rem; text-transform: uppercase; font-weight: 700; margin-top: 1.5rem; padding: 0 1rem; margin-bottom: 0.5rem; opacity: 0.6;">Managers</div>
                    
                    @if($specialty === 'Inventory Manager')
                        <a href="{{ route('manager.inventory.index') }}" class="nav-item {{ request()->routeIs('manager.inventory.*') ? 'active' : '' }}"><i class="fas fa-boxes-stacked"></i> Inventory Stock</a>
                        <a href="{{ route('manager.tools.lend.index') }}" class="nav-item {{ request()->routeIs('manager.tools.*') ? 'active' : '' }}"><i class="fas fa-tools"></i> Lend Tools</a>
                    @endif

                    @if($specialty === 'Marketplace Manager')
                        <a href="{{ route('manager.marketplace.index') }}" class="nav-item {{ request()->routeIs('manager.marketplace.*') ? 'active' : '' }}"><i class="fas fa-shop"></i> Marketplace</a>
                    @endif

                    @if($specialty === 'Agricultural Engineer')
                        <a href="{{ route('manager.agricultural.index') }}" class="nav-item {{ request()->routeIs('manager.agricultural.*') ? 'active' : '' }}"><i class="fas fa-seedling"></i> Garden MGMT</a>
                    @endif
                @endif

                @if(auth()->user()->role === 'member')
                    @php $member = auth()->user()->member; @endphp
                    
                    @if($member && $member->plotLodger)
                        <div style="color: var(--text-secondary); font-size: 0.75rem; text-transform: uppercase; font-weight: 700; margin-top: 1.5rem; padding: 0 1rem; margin-bottom: 0.5rem; opacity: 0.6;">Plot Lodger</div>
                        <a href="{{ route('plotlodger.my-plots.index') }}" class="nav-item {{ request()->routeIs('plotlodger.my-plots.*') ? 'active' : '' }}"><i class="fas fa-leaf"></i> My Plots</a>
                        <a href="{{ route('plotlodger.harvests.index') }}" class="nav-item {{ request()->routeIs('plotlodger.harvests.*') ? 'active' : '' }}"><i class="fas fa-wheat-awn"></i> My Harvests</a>
                        <a href="{{ route('plotlodger.invoices.index') }}" class="nav-item {{ request()->routeIs('plotlodger.invoices.*') ? 'active' : '' }}"><i class="fas fa-receipt"></i> My Invoices</a>
                        <a href="{{ route('plotlodger.plots.index') }}" class="nav-item {{ request()->routeIs('plotlodger.plots.*') ? 'active' : '' }}"><i class="fas fa-search-location"></i> Find Plots</a>
                        <a href="{{ route('plotlodger.tools.index') }}" class="nav-item {{ request()->routeIs('plotlodger.tools.*') ? 'active' : '' }}"><i class="fas fa-screwdriver-wrench"></i> Tool Library</a>
                        <a href="{{ route('plotlodger.leases.index') }}" class="nav-item {{ request()->routeIs('plotlodger.leases.*') ? 'active' : '' }}"><i class="fas fa-file-contract"></i> My Leases</a>
                    @endif

                    <div style="color: var(--text-secondary); font-size: 0.75rem; text-transform: uppercase; font-weight: 700; margin-top: 1.5rem; padding: 0 1rem; margin-bottom: 0.5rem; opacity: 0.6;">Community</div>
                    <a href="{{ route('plotlodger.marketplace.index') }}" class="nav-item {{ request()->routeIs('plotlodger.marketplace.*') ? 'active' : '' }}"><i class="fas fa-basket-shopping"></i> Marketplace Store</a>

                    @if($member && $member->volunteer)
                        <a href="{{ route('volunteer.index') }}" class="nav-item {{ request()->routeIs('volunteer.index') ? 'active' : '' }}"><i class="fas fa-hands-helping"></i> Volunteer Portal</a>
                        <a href="{{ route('volunteer.invoices.index') }}" class="nav-item {{ request()->routeIs('volunteer.invoices.*') ? 'active' : '' }}"><i class="fas fa-file-invoice-dollar"></i> Volunteer Invoices</a>
                    @endif
                @endif
            </nav>

            <div class="sidebar-footer" style="border-top: var(--glass-border); padding-top: 1rem;">
                <div style="color: white; font-weight: 500; font-size: 0.875rem; margin-bottom: 0.5rem; padding: 0 1rem;">
                    {{ auth()->user()->name }}
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                <button type="submit" class="nav-item logout-btn" style="width: 100%; text-align: left; background: none; border: none; cursor: pointer; color: #fda4af;">
                    <i class="fas fa-sign-out-alt"></i> Log Out
                </button>
                </form>
            </div>
        </aside>
        @endauth

        <main class="main-content" style="{{ !auth()->check() ? 'display: flex; flex-direction: column; justify-content: center;' : '' }}">
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-error">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any() && !request()->routeIs('login') && !request()->routeIs('register'))
                <div class="alert alert-error">
                    <ul style="margin-left: 1.5rem;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
    @yield('scripts')
</body>
</html>
