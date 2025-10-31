@extends('layouts.app')
@section('content')
<div class="pagetitle">
      <h1>Users Management</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
          <li class="breadcrumb-item active">Users</li>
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
                    All Users
                  </h5>
                  
                </div>
                @can('create users')
                <a href="{{ route('users.create') }}" class="btn btn-primary btn-sm shadow-sm">
                  Add New User
                </a>
                @endcan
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
                      <th scope="col">Name</th>
                      <th scope="col">Email</th>
                      <th scope="col">Role</th>
                      <th scope="col">Status</th>
                      <th scope="col">Joined</th>
                      <th scope="col" class="text-center" style="width: 150px;">Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    @forelse($users as $index => $user)
                    <tr class="border-bottom">
                      
                      <td>
                        <span class="badge bg-light text-dark border">#{{ ($users->currentPage() - 1) * $users->perPage() + $index + 1 }}</span>
                      </td>
                      <td>
                        {{ $user->name }}
                      </td>
                     
                    <td>
                      {{ $user->email }}
                    </td>
                      <td>
                        @foreach($user->roles as $role)
                          @if($role->name === 'super admin')
                            <span class="badge bg-danger bg-gradient px-3 py-2 shadow-sm">
                              {{ ucfirst($role->name) }}
                            </span>
                          @elseif($role->name === 'manager')
                            <span class="badge bg-warning bg-gradient px-3 py-2 shadow-sm">
                              {{ ucfirst($role->name) }}
                            </span>
                          @else
                            <span class="badge bg-info bg-gradient px-3 py-2 shadow-sm">
                              {{ ucfirst($role->name) }}
                            </span>
                          @endif
                        @endforeach
                        @if($user->roles->count() === 0)
                          <span class="badge bg-secondary px-3 py-2">
                            No Role
                          </span>
                        @endif
                      </td>
                      <td>
                        <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2">
                          Active
                        </span>
                      </td>
                      <td>
                        <small class="text-muted">{{ $user->created_at->format('M d, Y') }}</small>
                        <small class="text-muted d-block">{{ $user->created_at->diffForHumans() }}</small>
                      </td>
                      <td>
                        <div class="d-flex justify-content-center gap-2">
                          @can('view users')
                          <a href="{{ route('users.show', $user) }}" class="btn btn-sm btn-info text-white shadow-sm" title="View Details" data-bs-toggle="tooltip">
                            <i class="bi bi-eye"></i>
                          </a>
                          @endcan
                          @can('edit users')
                          <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-warning text-white shadow-sm" title="Edit User" data-bs-toggle="tooltip">
                            <i class="bi bi-pencil-square"></i>
                          </a>
                          @endcan
                          @can('delete users')
                          <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete {{ $user->name }}? This action cannot be undone.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger shadow-sm" title="Delete User" data-bs-toggle="tooltip">
                              <i class="bi bi-trash"></i>
                            </button>
                          </form>
                          @endcan
                        </div>
                      </td>
                    </tr>
                    @empty
                    <tr>
                      <td colspan="8" class="text-center py-5">
                        <div class="py-4">
                          <i class="bi bi-inbox display-1 text-muted"></i>
                          <p class="text-muted mt-3 mb-0">No users found in the system.</p>
                          @can('create users')
                          <a href="{{ route('users.create') }}" class="btn btn-primary mt-3">
                            <i class="bi bi-plus-circle me-2"></i>Create First User
                          </a>
                          @endcan
                        </div>
                      </td>
                    </tr>
                    @endforelse
                  </tbody>
                </table>
              </div>
              <!-- End Enhanced Table -->

              <!-- Enhanced Pagination -->
              @if($users->hasPages())
              <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                <div class="text-muted">
                  Showing {{ $users->firstItem() }} to {{ $users->lastItem() }} of {{ $users->total() }} users
                </div>
                <div>
                  {{ $users->links('pagination::bootstrap-5') }}
                </div>
              </div>
              @else
              <div class="mt-4 pt-3 border-top text-muted text-center">
                <small>Showing {{ $users->count() }} user(s)</small>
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
      .avatar-title {
        transition: all 0.3s ease;
      }
      .avatar-title:hover {
        transform: scale(1.1);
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
      // Select all checkbox
      document.getElementById('selectAll')?.addEventListener('change', function() {
        const checkboxes = document.querySelectorAll('tbody input[type="checkbox"]');
        checkboxes.forEach(checkbox => {
          checkbox.checked = this.checked;
        });
      });

      // Initialize tooltips
      document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
          return new bootstrap.Tooltip(tooltipTriggerEl);
        });
      });
    </script>

@endsection

