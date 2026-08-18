@extends('layouts.admin.main')
@section('title', 'Add User')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-black text-dark mb-1">Create Account</h2>
            <p class="text-secondary mb-0">Fill in the details to register a new user</p>
        </div>
        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-dark rounded-pill px-4 fw-bold">
            <i class="fa fa-arrow-left me-2"></i> Back
        </a>
    </div>

    <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
        <div class="card-body p-4 p-md-5 bg-white">
            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf
                
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label fw-bold text-muted small text-uppercase">Full Name</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 rounded-start-3"><i class="fa fa-user text-primary"></i></span>
                            <input type="text" name="name" value="{{ old('name') }}" 
                                   class="form-control bg-light border-start-0 rounded-end-3 py-2 @error('name') is-invalid @enderror" placeholder="Enter name">
                        </div>
                        @error('name') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold text-muted small text-uppercase">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 rounded-start-3"><i class="fa fa-envelope text-primary"></i></span>
                            <input type="email" name="email" value="{{ old('email') }}" 
                                   class="form-control bg-light border-start-0 rounded-end-3 py-2 @error('email') is-invalid @enderror" placeholder="name@company.com">
                        </div>
                        @error('email') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold text-muted small text-uppercase">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 rounded-start-3"><i class="fa fa-lock text-primary"></i></span>
                            <input type="password" name="password" 
                                   class="form-control bg-light border-start-0 rounded-end-3 py-2 @error('password') is-invalid @enderror" placeholder="••••••••">
                        </div>
                        @error('password') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold text-muted small text-uppercase">Phone Number</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 rounded-start-3"><i class="fa fa-phone text-primary"></i></span>
                            <input type="text" name="phone" value="{{ old('phone') }}" 
                                   class="form-control bg-light border-start-0 rounded-end-3 py-2 @error('phone') is-invalid @enderror" placeholder="+91...">
                        </div>
                        @error('phone') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold text-muted small text-uppercase">City</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 rounded-start-3"><i class="fa fa-map-marker-alt text-primary"></i></span>
                            <input type="text" name="city" value="{{ old('city') }}" 
                                   class="form-control bg-light border-start-0 rounded-end-3 py-2 @error('city') is-invalid @enderror" placeholder="e.g. Mumbai">
                        </div>
                        @error('city') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold text-muted small text-uppercase">Account Role</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 rounded-start-3"><i class="fa fa-shield-alt text-primary"></i></span>
                            <select name="role" class="form-select bg-light border-start-0 rounded-end-3 py-2">
                                <option value="user">User / Driver</option>
                                <option value="service_manager">Service Manager</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-bold text-muted small text-uppercase">Address</label>
                        <textarea name="address" rows="3" 
                                  class="form-control bg-light rounded-3 @error('address') is-invalid @enderror" placeholder="Full residential address">{{ old('address') }}</textarea>
                        @error('address') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12 pt-3">
                        <button type="submit" class="btn btn-primary w-100 py-3 rounded-3 fw-bold shadow-sm">
                            <i class="fa fa-check-circle me-2"></i> Create Account
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection