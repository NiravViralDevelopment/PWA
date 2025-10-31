@extends('layouts.app')
@section('content')
<div class="pagetitle">
      <h1>Create Role</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
          <li class="breadcrumb-item"><a href="{{ route('roles.index') }}">Roles</a></li>
          <li class="breadcrumb-item active">Create Role</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title">
                Add New Role
              </h5>

              <form action="{{ route('roles.store') }}" method="POST" class="row g-3">
                @csrf

                <div class="col-md-12">
                  <label for="name" class="form-label">Role Name <span class="text-danger">*</span></label>
                  <input type="text" class="form-control @error('name') is-invalid @enderror" 
                         id="name" name="name" value="{{ old('name') }}" 
                         placeholder="Enter role name (e.g., editor, moderator)" required>
                  @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                  <small class="text-muted">Role name should be lowercase with spaces (e.g., "content editor")</small>
                </div>

                <div class="col-md-12">
                  <label class="form-label">Assign Permissions</label>
                  <div class="row">
                    @foreach($permissions as $module => $modulePermissions)
                    <div class="col-md-6 mb-3">
                      <div class="card border">
                        <div class="card-header bg-light">
                          <h6 class="mb-0">{{ $module }} Permissions</h6>
                        </div>
                        <div class="card-body">
                          @foreach($modulePermissions as $permission)
                          <div class="form-check">
                            <input class="form-check-input" type="checkbox" 
                                   name="permissions[]" value="{{ $permission->id }}" 
                                   id="permission_{{ $permission->id }}"
                                   {{ old('permissions') && in_array($permission->id, old('permissions')) ? 'checked' : '' }}>
                            <label class="form-check-label" for="permission_{{ $permission->id }}">
                              {{ $permission->name }}
                            </label>
                          </div>
                          @endforeach
                        </div>
                      </div>
                    </div>
                    @endforeach
                  </div>
                  @if($permissions->count() === 0)
                    <div class="alert alert-warning">
                      No permissions found. <a href="{{ route('permissions.create') }}">Create permissions first</a>.
                    </div>
                  @endif
                </div>

                <div class="text-center mt-4">
                  <button type="submit" class="btn btn-primary btn-sm shadow-sm">
                    Create Role
                  </button>
                  <a href="{{ route('roles.index') }}" class="btn btn-secondary btn-sm shadow-sm">
                    Cancel
                  </a>
                </div>
              </form>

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
      .form-control:focus, .form-select:focus {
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
      .form-check {
        margin-bottom: 0.5rem;
      }
    </style>

@endsection

