<div class="main-sidebar sidebar-style-2">
    <aside id="sidebar-wrapper">
        <div class="sidebar-brand">
            <a href="index.html">Stisla</a>
        </div>
        <div class="sidebar-brand sidebar-brand-sm">
            <a href="index.html">St</a>
        </div>
        <ul class="sidebar-menu">
            {{-- <li class="menu-header">Dashboard</li> --}}
            <li class="nav-item dropdown">
                <a class="nav-link"
                    href="{{ route('home') }}">
                    <i class="fas fa-dashboard"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            {{-- <li class="menu-header">Users</li> --}}
            <li class="nav-item dropdown">
                <a class="nav-link"
                    href="{{ route('user.index') }}">
                    <i class="fas fa-users"></i>
                    <span>Users</span>
                </a>
            </li>

            {{-- <li class="menu-header">Products</li> --}}
            <li class="nav-item dropdown">
                <a class="nav-link"
                    href="{{ route('product.index') }}">
                    <i class="fas fa-box"></i>
                    <span>Products</span>
                </a>
            </li>

            <li class="nav-item dropdown">
                <a class="nav-link"
                    href="{{ route('category.index') }}">
                    <i class="fas fa-boxes"></i>
                    <span>Categories</span>
                </a>
            </li>
        </ul>
    </aside>
</div>
