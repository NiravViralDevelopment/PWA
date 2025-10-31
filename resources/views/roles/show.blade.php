@extends('layouts.app')
@section('content')
<div class="pagetitle">
      <h1>Role Details</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
          <li class="breadcrumb-item"><a href="{{ route('roles.index') }}">Roles</a></li>
          <li class="breadcrumb-item active">Role Details</li>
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
                  Role Information
                </h5>
                <div>
                  <a href="{{ route('roles.edit', $role) }}" class="btn btn-warning btn-sm shadow-sm">
                    Edit
                  </a>
                  <a href="{{ route('roles.index') }}" class="btn btn-secondary btn-sm shadow-sm">
                    Back
                  </a>
                </div>
              </div>

              <div class="row">
                <div class="col-lg-3 col-md-4 label">
                  Role Name
                </div>
                <div class="col-lg-9 col-md-8">
                  <strong>{{ ucfirst($role->name) }}</strong>
                </div>
              </div>

              <hr>

              <div class="row">
                <div class="col-lg-3 col-md-4 label">
                  Guard Name
                </div>
                <div class="col-lg-9 col-md-8">
                  <span class="badge bg-primary px-3 py-2">{{ $role->guard_name }}</span>
                </div>
              </div>

              <hr>

              <div class="row">
                <div class="col-lg-3 col-md-4 label">
                  Permissions
                </div>
                <div class="col-lg-9 col-md-8">
                  @if($role->permissions->count() > 0)
                    <div class="d-flex flex-wrap gap-2">
                      @foreach($role->permissions as $permission)
                        <span class="badge bg-info bg-gradient px-3 py-2">
                          {{ $permission->name }}
                        </span>
                      @endforeach
                    </div>
                    <small class="text-muted d-block mt-2">Total: {{ $role->permissions->count() }} permission(s)</small>
                  @else
                    <span class="text-muted">No permissions assigned</span>
                  @endif
                </div>
              </div>

              <hr>

              <div class="row">
                <div class="col-lg-3 col-md-4 label">
                  Created At
                </div>
                <div class="col-lg-9 col-md-8">
                  {{ $role->created_at->format('F d, Y') }}
                  <small class="text-muted d-block">{{ $role->created_at->diffForHumans() }}</small>
                </div>
              </div>

              <hr>

              <div class="row">
                <div class="col-lg-3 col-md-4 label">
                  Last Updated
                </div>
                <div class="col-lg-9 col-md-8">
                  {{ $role->updated_at->format('F d, Y') }}
                  <small class="text-muted d-block">{{ $role->updated_at->diffForHumans() }}</small>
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

