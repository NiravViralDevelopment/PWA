@extends('layouts.app')
@section('content')
<div class="pagetitle">
      <h1>Create Site</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
          <li class="breadcrumb-item"><a href="{{ route('sites.index') }}">Sites</a></li>
          <li class="breadcrumb-item active">Create Site</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title">
                Add New Site
              </h5>

              <form action="{{ route('sites.store') }}" method="POST" class="row g-3">
                @csrf

                <div class="col-md-6">
                  <label for="name" class="form-label">Site Name <span class="text-danger">*</span></label>
                  <input type="text" class="form-control @error('name') is-invalid @enderror" 
                         id="name" name="name" value="{{ old('name') }}" 
                         placeholder="Enter site name" required>
                  @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <div class="col-md-6">
                  <label for="location" class="form-label">Location <span class="text-danger">*</span></label>
                  <input type="text" class="form-control @error('location') is-invalid @enderror" 
                         id="location" name="location" value="{{ old('location') }}" 
                         placeholder="Enter location" required>
                  @error('location')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <div class="col-md-6">
                  <label for="manager_id" class="form-label">Manager <span class="text-danger">*</span></label>
                  <select class="form-select @error('manager_id') is-invalid @enderror" 
                          id="manager_id" name="manager_id" required>
                    <option value="">Select a manager</option>
                    @foreach($managers as $manager)
                      <option value="{{ $manager->id }}" {{ old('manager_id') == $manager->id ? 'selected' : '' }}>
                        {{ $manager->name }} ({{ $manager->email }})
                      </option>
                    @endforeach
                  </select>
                  @error('manager_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                  @if($managers->count() === 0)
                    <small class="text-warning">No managers found. Please create a manager user first.</small>
                  @endif
                </div>

                <div class="col-md-6">
                  <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                  <select class="form-select @error('status') is-invalid @enderror" 
                          id="status" name="status" required>
                    <option value="">Select status</option>
                    <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                  </select>
                  @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <div class="text-center mt-4">
                  <button type="submit" class="btn btn-primary btn-sm shadow-sm">
                    Create Site
                  </button>
                  <a href="{{ route('sites.index') }}" class="btn btn-secondary btn-sm shadow-sm">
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
    </style>

@endsection

