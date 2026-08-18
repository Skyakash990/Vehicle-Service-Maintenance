@extends('layouts.admin.main')
@section('title', 'Profile')

@section('styles')
@endsection

@section('content')
    <div class="card p-4">
        <h5>Profile Information</h5>
        <p>Update your account's profile information and email address.</p>
        <div class="row">
            <form action="{{route('admin.profile.update',$user->id)}}" method="POST">
                @csrf
                @method('PUT')
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" value="{{$user->name}}" class="form-control" name="name">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" value="{{$user->email}}" class="form-control" name="email">
                    </div>
                </div>
                <button type="submit" class="btn btn-dark fw-medium">Save</button>
            </form>
        </div>
    </div>
        
    <div class="card p-4 mt-4">
        <h5>Update Password</h5>
        <p>Ensure your account is using a long, random password to stay secure</p>
        <div class="row">
            <form action="{{route('admin.profile.password',$user->id)}}" method="POST">
                @csrf
                @method('PUT')
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Current Password</label>
                        <input type="password"  class="form-control" name="old_password">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">New Password</label>
                        <input type="password" class="form-control" name="new_password">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Confirm Password</label>
                        <input type="password" class="form-control" name="new_password_confirmation">
                    </div>
                </div>
                <button class="btn btn-dark fw-medium">Save</button>
            </form>
        </div>
    </div>
@endsection

@section('scripts')

@endsection
