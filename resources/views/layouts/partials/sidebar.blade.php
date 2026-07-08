<ul class="nav flex-column">

    {{-- Dashboard --}}
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
            <i class="bi bi-grid-1x2-fill"></i> Dashboard
        </a>
    </li>

    {{-- MANAGEMENT --}}
    <li class="nav-section-header">Management</li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('rooms.*') ? 'active' : '' }}" href="{{ route('rooms.index') }}">
            <i class="bi bi-door-open"></i> Rooms
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('bookings.*') ? 'active' : '' }}" href="{{ route('bookings.index') }}">
            <i class="bi bi-calendar-event"></i> Bookings
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('guests.*') ? 'active' : '' }}" href="{{ route('guests.index') }}">
            <i class="bi bi-people"></i> Guests
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('check-ins.*') ? 'active' : '' }}" href="{{ route('check-ins.index') }}">
            <i class="bi bi-check2-square"></i> Check‑in
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('check-outs.*') ? 'active' : '' }}" href="{{ route('check-outs.index') }}">
            <i class="bi bi-box-arrow-right"></i> Check‑out
        </a>
    </li>

    {{-- FINANCE --}}
    <li class="nav-section-header">Finance</li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('invoices.*') ? 'active' : '' }}" href="{{ route('invoices.index') }}">
            <i class="bi bi-receipt"></i> Invoices
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('payments.*') ? 'active' : '' }}" href="{{ route('payments.index') }}">
            <i class="bi bi-cash"></i> Payments
        </a>
    </li>

    {{-- OPERATIONS --}}
    <li class="nav-section-header">Operations</li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('cleanings.*') ? 'active' : '' }}" href="{{ route('cleanings.index') }}">
            <i class="bi bi-brush"></i> Cleaning
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('maintenances.*') ? 'active' : '' }}" href="{{ route('maintenances.index') }}">
            <i class="bi bi-tools"></i> Maintenance
        </a>
    </li>

    {{-- RESTAURANT --}}
    <li class="nav-section-header">Food & Beverage</li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('restaurant.index') ? 'active' : '' }}" href="{{ route('restaurant.index') }}">
            <i class="bi bi-cup-hot"></i> Orders
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('restaurant.tables') ? 'active' : '' }}" href="{{ route('restaurant.tables') }}">
            <i class="bi bi-table"></i> Tables
        </a>
    </li>

    {{-- INVENTORY --}}
    <li class="nav-section-header">Inventory</li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('inventory.index') ? 'active' : '' }}" href="{{ route('inventory.index') }}">
            <i class="bi bi-box-seam"></i> Items
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('inventory.low-stock') ? 'active' : '' }}" href="{{ route('inventory.low-stock') }}">
            <i class="bi bi-exclamation-triangle"></i> Low Stock
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}" href="{{ route('suppliers.index') }}">
            <i class="bi bi-truck"></i> Suppliers
        </a>
    </li>

    {{-- HR --}}
    <li class="nav-section-header">Human Resources</li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('staff.*') ? 'active' : '' }}" href="{{ route('staff.index') }}">
            <i class="bi bi-person-badge"></i> Staff
        </a>
    </li>

    {{-- REPORTS --}}
    <li class="nav-section-header">Reports</li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('reports.index') ? 'active' : '' }}" href="{{ route('reports.index') }}">
            <i class="bi bi-grid"></i> Dashboard
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('reports.revenue') ? 'active' : '' }}" href="{{ route('reports.revenue') }}">
            <i class="bi bi-cash"></i> Revenue
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('reports.occupancy') ? 'active' : '' }}" href="{{ route('reports.occupancy') }}">
            <i class="bi bi-building"></i> Occupancy
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('reports.bookings') ? 'active' : '' }}" href="{{ route('reports.bookings') }}">
            <i class="bi bi-calendar-event"></i> Bookings
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('reports.guests') ? 'active' : '' }}" href="{{ route('reports.guests') }}">
            <i class="bi bi-people"></i> Guests
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('reports.rooms') ? 'active' : '' }}" href="{{ route('reports.rooms') }}">
            <i class="bi bi-door-open"></i> Rooms
        </a>
    </li>

</ul>