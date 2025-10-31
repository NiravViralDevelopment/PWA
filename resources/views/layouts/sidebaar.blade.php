<aside id="sidebar" class="sidebar">

<ul class="sidebar-nav" id="sidebar-nav">

  <li class="nav-item">
    <a class="nav-link " href="{{ route('dashboard') }}">
      <i class="bi bi-grid"></i>
      <span>Dashboard</span>
    </a>
  </li><!-- End Dashboard Nav -->

 

 
@can('view users')
  <li class="nav-item">
    <a class="nav-link collapsed" href="{{ route('users.index') }}">
      <i class="bi bi-dash-circle"></i>
      <span>Users</span>
    </a>
  </li><!-- End Users Nav -->
@endcan

@can('create sites')
  <li class="nav-item">
    <a class="nav-link collapsed" href="{{ route('sites.index') }}">
      <i class="bi bi-building"></i>
      <span>Sites</span>
    </a>
  </li><!-- End Sites Nav -->
@endcan

@can('view roles')
  <li class="nav-item">
    <a class="nav-link collapsed" href="{{ route('roles.index') }}">
      <i class="bi bi-shield-check"></i>
      <span>Roles</span>
    </a>
  </li><!-- End Roles Nav -->
@endcan
@can('view permissions')
  <li class="nav-item">
    <a class="nav-link collapsed" href="{{ route('permissions.create') }}">
      <i class="bi bi-key"></i>
      <span>Add Permission</span>
    </a>
  </li><!-- End Permissions Nav -->
@endcan


@can('manage bookings')
  <li class="nav-item">
    <a class="nav-link collapsed" href="{{ route('permissions.create') }}">
      <i class="bi bi-list"></i>
      <span>Bookings</span>
    </a>
  </li><!-- End Permissions Nav -->
@endcan

</ul>

</aside><!-- End Sidebar-->