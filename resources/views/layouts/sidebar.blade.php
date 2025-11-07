<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('dashboard') }}">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-blog"></i>
        </div>
        <div class="sidebar-brand-text mx-3">My Blog</div>
    </a>

    <hr class="sidebar-divider my-0">

    <!-- Dashboard -->
    <li class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('dashboard') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span></a>
    </li>

    <hr class="sidebar-divider">

    <!-- Posts -->
    <li class="nav-item {{ request()->is('posts*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('posts.index') }}">
            <i class="fas fa-fw fa-pen"></i>
            <span>My Posts</span>
        </a>
    </li>

    <hr class="sidebar-divider d-none d-md-block">

    <!-- Blog Count (session value) -->
    <li class="nav-item">
        <a class="nav-link" href="#">
            <i class="fas fa-fw fa-list-ol"></i>
            <span>Total Posts: {{ session('my_posts_count', 0) }}</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    <!-- Logout -->
    <li class="nav-item">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="nav-link btn btn-link text-left text-white">
                <i class="fas fa-fw fa-sign-out-alt"></i>
                <span>Logout</span>
            </button>
        </form>
    </li>

    <hr class="sidebar-divider d-none d-md-block">

</ul>
<!-- End of Sidebar -->
