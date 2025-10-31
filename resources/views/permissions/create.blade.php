@extends('layouts.app')
@section('content')
<div class="pagetitle">
      <h1>Add Permission</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
          <li class="breadcrumb-item active">Add Permission</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="card-title mb-0">
                  Add New Permission
                </h5>
                <a href="{{ route('roles.index') }}" class="btn btn-secondary btn-sm shadow-sm">
                  Back to Roles
                </a>
              </div>

              @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                  {{ session('success') }}
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
              @endif

              <form action="{{ route('permissions.store') }}" method="POST" class="row g-3">
                @csrf

                <div class="col-md-12">
                  <label for="name" class="form-label">Permission Name <span class="text-danger">*</span></label>
                  <input type="text" class="form-control @error('name') is-invalid @enderror" 
                         id="name" name="name" value="{{ old('name') }}" 
                         placeholder="Enter permission name (e.g., view sites, create sites)" required>
                  @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                  <small class="text-muted">
                    Permission name should be lowercase with spaces (e.g., "view sites", "create sites", "edit sites", "delete sites")
                  </small>
                </div>

                <div class="text-center mt-4">
                  <button type="submit" class="btn btn-primary btn-sm shadow-sm">
                    Create Permission
                  </button>
                  <button type="button" class="btn btn-secondary btn-sm shadow-sm" onclick="document.getElementById('name').value = '';">
                    Clear
                  </button>
                </div>
              </form>

              <hr class="my-4">

              <div class="alert alert-info">
                <h6 class="alert-heading">Permission Naming Convention</h6>
                <p class="mb-0">Follow this pattern: <code>action resource</code></p>
                <ul class="mb-0 mt-2">
                  <li><strong>Actions:</strong> view, create, edit, delete, publish, manage, etc.</li>
                  <li><strong>Resources:</strong> users, sites, blogs, roles, permissions, etc.</li>
                  <li><strong>Examples:</strong> view users, create sites, delete blogs, publish posts</li>
                </ul>
              </div>

            </div>
          </div>

        </div>
      </div>
    </section>

    <style>
      .form-label {
        font-weight: 600;
        color: #495057;
        margin-bottom: 0.5rem;
      }
      .form-control:focus {
        border-color: #86b7fe;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
      }
      .card {
        border: none;
        box-shadow: 0 2px 15px rgba(0,0,0,0.08);
      }
      .card-body {
        padding: 2rem;
      }
      .btn {
        transition: all 0.2s ease;
      }
      .btn:hover {
        transform: translateY(-2px);
      }
      code {
        background-color: #f8f9fa;
        padding: 2px 6px;
        border-radius: 3px;
        font-size: 0.9em;
      }
    </style>

@endsection

