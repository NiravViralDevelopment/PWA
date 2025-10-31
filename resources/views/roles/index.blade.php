@extends('layouts.app')
@section('content')
<div class="pagetitle">
      <h1>Roles Management</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
          <li class="breadcrumb-item active">Roles</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                  <h5 class="card-title mb-0">
                    All Roles
                  </h5>
                  
                </div>
                <a href="{{ route('roles.create') }}" class="btn btn-primary btn-sm shadow-sm">
                  Add New Role
                </a>
              </div>

              @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                  {{ session('success') }}
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
              @endif

              @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                  {{ session('error') }}
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
              @endif

              <!-- Enhanced Table -->
              <div class="table-responsive">
                <table class="table table-hover align-middle">
                  <thead class="table-light">
                    <tr>
                      <th scope="col" style="width: 60px;">ID</th>
                      <th scope="col">Role Name</th>
                      <th scope="col">Permissions</th>
                      <th scope="col">Created</th>
                      <th scope="col" class="text-center" style="width: 150px;">Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    @forelse($roles as $index => $role)
                    <tr class="border-bottom">
                      <td>
                        <span class="badge bg-light text-dark border">#{{ ($roles->currentPage() - 1) * $roles->perPage() + $index + 1 }}</span>
                      </td>
                      <td>
                        <strong>{{ ucfirst($role->name) }}</strong>
                      </td>
                      <td>
                        @if($role->permissions->count() > 0)
                          <div class="d-flex flex-wrap gap-1">
                            @foreach($role->permissions->take(3) as $permission)
                              <span class="badge bg-info bg-gradient px-2 py-1">
                                {{ $permission->name }}
                              </span>
                            @endforeach
                            @if($role->permissions->count() > 3)
                              <span class="badge bg-secondary px-2 py-1">
                                +{{ $role->permissions->count() - 3 }} more
                              </span>
                            @endif
                          </div>
                        @else
                          <span class="text-muted">No permissions</span>
                        @endif
                      </td>
                      <td>
                        <small class="text-muted">{{ $role->created_at->format('M d, Y') }}</small>
                        <small class="text-muted d-block">{{ $role->created_at->diffForHumans() }}</small>
                      </td>
                      <td>
                        <div class="d-flex justify-content-center gap-2">
                          <a href="{{ route('roles.show', $role) }}" class="btn btn-sm btn-info text-white shadow-sm" title="View Details" data-bs-toggle="tooltip">
                            <i class="bi bi-eye"></i>
                          </a>
                          <a href="{{ route('roles.edit', $role) }}" class="btn btn-sm btn-warning text-white shadow-sm" title="Edit Role" data-bs-toggle="tooltip">
                            <i class="bi bi-pencil-square"></i>
                          </a>
                          @if(!in_array($role->name, ['super admin', 'manager', 'user']))
                          <form action="{{ route('roles.destroy', $role) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete {{ $role->name }}? This action cannot be undone.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger shadow-sm" title="Delete Role" data-bs-toggle="tooltip">
                              <i class="bi bi-trash"></i>
                            </button>
                          </form>
                          @endif
                        </div>
                      </td>
                    </tr>
                    @empty
                    <tr>
                      <td colspan="5" class="text-center py-5">
                        <div class="py-4">
                          <i class="bi bi-inbox display-1 text-muted"></i>
                          <p class="text-muted mt-3 mb-0">No roles found in the system.</p>
                          <a href="{{ route('roles.create') }}" class="btn btn-primary mt-3">
                            Create First Role
                          </a>
                        </div>
                      </td>
                    </tr>
                    @endforelse
                  </tbody>
                </table>
              </div>
              <!-- End Enhanced Table -->

              <!-- Enhanced Pagination -->
              @if($roles->hasPages())
              <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                <div class="text-muted">
                  Showing {{ $roles->firstItem() }} to {{ $roles->lastItem() }} of {{ $roles->total() }} roles
                </div>
                <div>
                  {{ $roles->links('pagination::bootstrap-5') }}
                </div>
              </div>
              @else
              <div class="mt-4 pt-3 border-top text-muted text-center">
                <small>Showing {{ $roles->count() }} role(s)</small>
              </div>
              @endif

            </div>
          </div>

        </div>
      </div>
    </section>

    <style>
      .table-hover tbody tr:hover {
        background-color: #f8f9fa;
        transform: scale(1.01);
        transition: all 0.2s ease;
      }
      .table-hover tbody tr {
        transition: all 0.2s ease;
      }
      .btn {
        transition: all 0.2s ease;
      }
      .btn:hover {
        transform: translateY(-2px);
      }
      .badge {
        font-weight: 500;
      }
      .card {
        border: none;
        box-shadow: 0 2px 15px rgba(0,0,0,0.08);
      }
      .card-body {
        padding: 2rem;
      }
      .table thead th {
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #dee2e6;
      }
    </style>

    <script>
      // Initialize tooltips
      document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
          return new bootstrap.Tooltip(tooltipTriggerEl);
        });
      });
    </script>

@endsection

