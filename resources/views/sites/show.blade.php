@extends('layouts.app')
@section('content')
<div class="pagetitle">
      <h1>Site Details</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
          <li class="breadcrumb-item"><a href="{{ route('sites.index') }}">Sites</a></li>
          <li class="breadcrumb-item active">Site Details</li>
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
                  Site Information
                </h5>
                <div>
                  <a href="{{ route('sites.edit', $site) }}" class="btn btn-warning btn-sm shadow-sm">
                    Edit
                  </a>
                  <a href="{{ route('sites.index') }}" class="btn btn-secondary btn-sm shadow-sm">
                    Back
                  </a>
                </div>
              </div>

              <div class="row">
                <div class="col-lg-3 col-md-4 label">
                  Site Name
                </div>
                <div class="col-lg-9 col-md-8">
                  <strong>{{ $site->name }}</strong>
                </div>
              </div>

              <hr>

              <div class="row">
                <div class="col-lg-3 col-md-4 label">
                  Location
                </div>
                <div class="col-lg-9 col-md-8">
                  {{ $site->location }}
                </div>
              </div>

              <hr>

              <div class="row">
                <div class="col-lg-3 col-md-4 label">
                  Manager
                </div>
                <div class="col-lg-9 col-md-8">
                  @if($site->manager)
                    <div class="d-flex align-items-center">
                      <div class="avatar-lg me-3">
                        <div class="avatar-title bg-gradient-primary text-white rounded-circle shadow-sm" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 20px;">
                          {{ strtoupper(substr($site->manager->name, 0, 1)) }}
                        </div>
                      </div>
                      <div>
                        <strong>{{ $site->manager->name }}</strong>
                        <small class="text-muted d-block">{{ $site->manager->email }}</small>
                      </div>
                    </div>
                  @else
                    <span class="text-muted">No Manager Assigned</span>
                  @endif
                </div>
              </div>

              <hr>

              <div class="row">
                <div class="col-lg-3 col-md-4 label">
                  Status
                </div>
                <div class="col-lg-9 col-md-8">
                  @if($site->status === 'active')
                    <span class="badge bg-success bg-gradient px-3 py-2 shadow-sm">
                      Active
                    </span>
                  @else
                    <span class="badge bg-secondary bg-gradient px-3 py-2 shadow-sm">
                      Inactive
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
                  {{ $site->created_at->format('F d, Y') }}
                  <small class="text-muted d-block">{{ $site->created_at->diffForHumans() }}</small>
                </div>
              </div>

              <hr>

              <div class="row">
                <div class="col-lg-3 col-md-4 label">
                  Last Updated
                </div>
                <div class="col-lg-9 col-md-8">
                  {{ $site->updated_at->format('F d, Y') }}
                  <small class="text-muted d-block">{{ $site->updated_at->diffForHumans() }}</small>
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

