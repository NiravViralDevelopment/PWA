@extends('layouts.app')
@section('content')
<div class="pagetitle">
      <h1>Sites Management</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
          <li class="breadcrumb-item active">Sites</li>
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
                    All Sites
                  </h5>
                  
                </div>
                <a href="{{ route('sites.create') }}" class="btn btn-primary btn-sm shadow-sm">
                  Add New Site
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
                      <th scope="col">Site Name</th>
                      <th scope="col">Location</th>
                      <th scope="col">Manager</th>
                      <th scope="col">Status</th>
                      <th scope="col">Created</th>
                      <th scope="col" class="text-center" style="width: 150px;">Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    @forelse($sites as $index => $site)
                    <tr class="border-bottom">
                      <td>
                        <span class="badge bg-light text-dark border">#{{ ($sites->currentPage() - 1) * $sites->perPage() + $index + 1 }}</span>
                      </td>
                      <td>
                        <strong>{{ $site->name }}</strong>
                      </td>
                      <td>
                        {{ $site->location }}
                      </td>
                      <td>
                        @if($site->manager)
                          <div class="d-flex align-items-center">
                            <div class="avatar-md me-2">
                              <div class="avatar-title bg-gradient-primary text-white rounded-circle shadow-sm" style="width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 14px;">
                                {{ strtoupper(substr($site->manager->name, 0, 1)) }}
                              </div>
                            </div>
                            <span>{{ $site->manager->name }}</span>
                          </div>
                        @else
                          <span class="text-muted">No Manager</span>
                        @endif
                      </td>
                      <td>
                        @if($site->status === 'active')
                          <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 ">
                            Active 
                          </span>
                        @else
                          <span class="badge bg-secondary bg-gradient px-3 py-2 shadow-sm">
                            Inactive
                          </span>
                        @endif
                      </td>
                      <td>
                        <small class="text-muted">{{ $site->created_at->format('M d, Y') }}</small>
                        <small class="text-muted d-block">{{ $site->created_at->diffForHumans() }}</small>
                      </td>
                      <td>
                        <div class="d-flex justify-content-center gap-2">
                          <a href="{{ route('sites.show', $site) }}" class="btn btn-sm btn-info text-white shadow-sm" title="View Details" data-bs-toggle="tooltip">
                            <i class="bi bi-eye"></i>
                          </a>
                          <a href="{{ route('sites.edit', $site) }}" class="btn btn-sm btn-warning text-white shadow-sm" title="Edit Site" data-bs-toggle="tooltip">
                            <i class="bi bi-pencil-square"></i>
                          </a>
                          <form action="{{ route('sites.destroy', $site) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete {{ $site->name }}? This action cannot be undone.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger shadow-sm" title="Delete Site" data-bs-toggle="tooltip">
                              <i class="bi bi-trash"></i>
                            </button>
                          </form>
                        </div>
                      </td>
                    </tr>
                    @empty
                    <tr>
                      <td colspan="7" class="text-center py-5">
                        <div class="py-4">
                          <i class="bi bi-inbox display-1 text-muted"></i>
                          <p class="text-muted mt-3 mb-0">No sites found in the system.</p>
                          <a href="{{ route('sites.create') }}" class="btn btn-primary mt-3">
                            Create First Site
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
              @if($sites->hasPages())
              <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                <div class="text-muted">
                  Showing {{ $sites->firstItem() }} to {{ $sites->lastItem() }} of {{ $sites->total() }} sites
                </div>
                <div>
                  {{ $sites->links('pagination::bootstrap-5') }}
                </div>
              </div>
              @else
              <div class="mt-4 pt-3 border-top text-muted text-center">
                <small>Showing {{ $sites->count() }} site(s)</small>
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
      // Initialize tooltips
      document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
          return new bootstrap.Tooltip(tooltipTriggerEl);
        });
      });
    </script>

@endsection

