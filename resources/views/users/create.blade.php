@extends('layouts.app')
@section('content')
<div class="pagetitle">
      <h1>Create User</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
          <li class="breadcrumb-item"><a href="{{ route('users.index') }}">Users</a></li>
          <li class="breadcrumb-item active">Create User</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title">
                Add New User
              </h5>

              <form action="{{ route('users.store') }}" method="POST" class="row g-3">
                @csrf

                <div class="col-md-6">
                  <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
                  <input type="text" class="form-control @error('name') is-invalid @enderror" 
                         id="name" name="name" value="{{ old('name') }}" 
                         placeholder="Enter full name" required>
                  @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <div class="col-md-6">
                  <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                  <input type="email" class="form-control @error('email') is-invalid @enderror" 
                         id="email" name="email" value="{{ old('email') }}" 
                         placeholder="Enter email address" required>
                  @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <div class="col-md-6">
                  <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                  <div class="input-group">
                    <input type="password" class="form-control @error('password') is-invalid @enderror" 
                           id="password" name="password" 
                           placeholder="Enter password (min 8 characters)" required>
                    <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                      <i class="bi bi-eye" id="togglePasswordIcon"></i>
                    </button>
                  </div>
                  @error('password')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                  @enderror
                  <small class="text-muted">Password must be at least 8 characters long</small>
                </div>

                <div class="col-md-6">
                  <label for="password_confirmation" class="form-label">Confirm Password <span class="text-danger">*</span></label>
                  <div class="input-group">
                    <input type="password" class="form-control" 
                           id="password_confirmation" name="password_confirmation" 
                           placeholder="Confirm password" required>
                    <button class="btn btn-outline-secondary" type="button" id="togglePasswordConfirmation">
                      <i class="bi bi-eye" id="togglePasswordConfirmationIcon"></i>
                    </button>
                  </div>
                </div>

                <div class="col-md-6">
                  <label for="role" class="form-label">Role <span class="text-danger">*</span></label>
                  <select class="form-select @error('role') is-invalid @enderror" 
                          id="role" name="role" required>
                    <option value="">Select a role</option>
                    @foreach($roles as $role)
                      <option value="{{ $role->name }}" {{ old('role') === $role->name ? 'selected' : '' }}>
                        {{ ucfirst($role->name) }}
                      </option>
                    @endforeach
                  </select>
                  @error('role')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                

                <div class="text-center mt-4">
                  <button type="submit" class="btn btn-primary btn-sm shadow-sm">
                    Create User
                  </button>
                  <a href="{{ route('users.index') }}" class="btn btn-secondary btn-sm shadow-sm">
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
      .input-group-text {
        background-color: #f8f9fa;
        border-color: #dee2e6;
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

    <script>
      // Toggle password visibility
      document.getElementById('togglePassword')?.addEventListener('click', function() {
        const passwordInput = document.getElementById('password');
        const passwordIcon = document.getElementById('togglePasswordIcon');
        
        if (passwordInput.type === 'password') {
          passwordInput.type = 'text';
          passwordIcon.classList.remove('bi-eye');
          passwordIcon.classList.add('bi-eye-slash');
        } else {
          passwordInput.type = 'password';
          passwordIcon.classList.remove('bi-eye-slash');
          passwordIcon.classList.add('bi-eye');
        }
      });

      // Toggle confirm password visibility
      document.getElementById('togglePasswordConfirmation')?.addEventListener('click', function() {
        const passwordInput = document.getElementById('password_confirmation');
        const passwordIcon = document.getElementById('togglePasswordConfirmationIcon');
        
        if (passwordInput.type === 'password') {
          passwordInput.type = 'text';
          passwordIcon.classList.remove('bi-eye');
          passwordIcon.classList.add('bi-eye-slash');
        } else {
          passwordInput.type = 'password';
          passwordIcon.classList.remove('bi-eye-slash');
          passwordIcon.classList.add('bi-eye');
        }
      });
    </script>

@endsection

