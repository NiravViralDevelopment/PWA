@extends('layouts.app')
@section('content')
<div class="pagetitle">
      <h1>User Details</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
          <li class="breadcrumb-item"><a href="{{ route('users.index') }}">Users</a></li>
          <li class="breadcrumb-item active">User Details</li>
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
                  User Information
                </h5>
                <div>
                  @can('edit users')
                  <a href="{{ route('users.edit', $user) }}" class="btn btn-warning btn-sm shadow-sm">
                    Edit
                  </a>
                  @endcan
                  <a href="{{ route('users.index') }}" class="btn btn-secondary btn-sm shadow-sm">
                    Back
                  </a>
                </div>
              </div>

              <div class="row">
                <div class="col-lg-3 col-md-4 label">Avatar</div>
                <div class="col-lg-9 col-md-8">
                  <div class="d-flex align-items-center">
                    <div class="avatar-lg me-3">
                      <div class="avatar-title bg-gradient-primary text-white rounded-circle shadow-sm" style="width: 70px; height: 70px; display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 28px;">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                      </div>
                    </div>
                    <div>
                      <h5 class="mb-0">{{ $user->name }}</h5>
                      <small class="text-muted">User ID: {{ $user->id }}</small>
                    </div>
                  </div>
                </div>
              </div>

              <hr>

              <div class="row">
                <div class="col-lg-3 col-md-4 label">
                  Full Name
                </div>
                <div class="col-lg-9 col-md-8">
                  <strong>{{ $user->name }}</strong>
                </div>
              </div>

              <hr>

              <div class="row">
                <div class="col-lg-3 col-md-4 label">
                  Email
                </div>
                <div class="col-lg-9 col-md-8">
                  {{ $user->email }}
                </div>
              </div>

              <hr>

              <div class="row">
                <div class="col-lg-3 col-md-4 label">
                  Role(s)
                </div>
                <div class="col-lg-9 col-md-8">
                  @foreach($user->roles as $role)
                    @if($role->name === 'super admin')
                      <span class="badge bg-danger bg-gradient px-3 py-2 shadow-sm me-2">
                        {{ ucfirst($role->name) }}
                      </span>
                    @elseif($role->name === 'manager')
                      <span class="badge bg-warning bg-gradient px-3 py-2 shadow-sm me-2">
                        {{ ucfirst($role->name) }}
                      </span>
                    @else
                      <span class="badge bg-info bg-gradient px-3 py-2 shadow-sm me-2">
                        {{ ucfirst($role->name) }}
                      </span>
                    @endif
                  @endforeach
                  @if($user->roles->count() === 0)
                    <span class="badge bg-secondary px-3 py-2">
                      No Role
                    </span>
                  @endif
                </div>
              </div>

              <hr>

              <div class="row">
                <div class="col-lg-3 col-md-4 label">
                  Created At
                </div>
                <div class="col-lg-9 col-md-8">
                  {{ $user->created_at->format('F d, Y') }}
                  <small class="text-muted d-block">{{ $user->created_at->diffForHumans() }}</small>
                </div>
              </div>

              <hr>

              <div class="row">
                <div class="col-lg-3 col-md-4 label">
                  Last Updated
                </div>
                <div class="col-lg-9 col-md-8">
                  {{ $user->updated_at->format('F d, Y') }}
                  <small class="text-muted d-block">{{ $user->updated_at->diffForHumans() }}</small>
                </div>
              </div>

            </div>
          </div>

        </div>
      </div>
    </section>

    <style>
      .label {
        font-weight: 600;
        color: #495057;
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
      hr {
        margin: 1.5rem 0;
      }
    </style>

@endsection

