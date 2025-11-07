<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
  <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('dashboard') }}">
    <div class="sidebar-brand-icon rotate-n-15"><i class="fas fa-feather-alt"></i></div>
    <div class="sidebar-brand-text mx-3">BlogStack</div>
  </a>

  <hr class="sidebar-divider my-0">
  <li class="nav-item">
    <a class="nav-link" href="{{ route('dashboard') }}"><i class="fas fa-fw fa-tachometer-alt"></i><span>Dashboard</span></a>
  </li>

  <hr class="sidebar-divider">
  <div class="sidebar-heading">Blog</div>
  <li class="nav-item">
    <a class="nav-link" href="{{ route('posts.index') }}">
      <i class="fas fa-fw fa-blog"></i>
      <span>My Posts</span>
      <span class="badge badge-info ml-2">{{ session('my_posts_count',0) }}</span>
    </a>
  </li>
</ul>
