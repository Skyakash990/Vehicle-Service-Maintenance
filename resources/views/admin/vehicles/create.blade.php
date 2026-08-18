@extends('layouts.admin.main')
@section('title', 'Add Vehicle')

@section('content')
    <div class="card card-custom p-4">
        <h5>Add Vehicle</h5>

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif


        <form method="POST" action="{{ route('admin.vehicles.store') }}" enctype="multipart/form-data">
            @csrf
            {{-- hidden fields --}}
            {{-- <input type="hidden" name="user_id" value="{{ auth()->id() }}"> --}}

            <div class="row g-3">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">User <span class="text-danger">*</span></label>

                        <select name="user_id" class="form-control">
                            <option value="">Select User</option>

                            @foreach ($users as $user)
                                <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('user_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                </div>
                {{-- Owner Name --}}
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>Owner Name</label>
                        @include('layouts.form.label', [
                            'required' => true,
                        ])
                        <input type="text" placeholder="Enter Owner Name" name="owner_name" class="form-control"
                            value="{{ old('owner_name') }}">
                        @error('owner_name')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <!-- Vehicle Type -->
                    <div class="mb-3">
                        <label>Vehicle Type</label>
                        @include('layouts.form.label', [
                            'required' => true,
                        ])
                        <select name="vehicle_type" id="" class="form-control">
                            <option value="">Select Vehicle Type</option>
                            <option value="car" {{ old('vehicle_type') == 'car' ? 'selected' : '' }}>Car</option>
                            <option value="bike" {{ old('vehicle_type') == 'bike' ? 'selected' : '' }}>Bike</option>
                            <option value="truck" {{ old('vehicle_type') == 'truck' ? 'selected' : '' }}>Truck</option>
                        </select>
                        @error('vehicle_type')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>


                <!-- Brand -->
                <div class="col-md-4">
                    <div class="mb-3">
                        <label>Brand</label>
                        @include('layouts.form.label', [
                            'required' => true,
                        ])
                        <input type="text" placeholder="Enter vehicle brand" name="brand" class="form-control"
                            value="{{ old('brand') }}">
                        @error('brand')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <!-- Model -->
                <div class="col-md-4">
                    <div class="mb-3">
                        <label>Model</label>
                        @include('layouts.form.label', [
                            'required' => true,
                        ])
                        <input type="text" placeholder="Enter vehicle model" name="model" class="form-control"
                            value="{{ old('model') }}">
                        @error('model')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <!-- Purchase Date -->
                <div class="col-md-4">
                    <div class="mb-3">
                        <label>Purchase Date</label>
                        @include('layouts.form.label', [
                            'required' => true,
                        ])
                        <input type="date" name="vehicle_purchase_date" class="form-control"
                            value="{{ old('vehicle_purchase_date') }}">
                        @error('vehicle_purchase_date')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <!-- RC Proof -->
                <div class="col-md-4">
                    <div class="mb-3">
                        <label>RC Proof (Image/PDF)</label>
                        @include('layouts.form.label', [
                            'required' => true,
                        ])
                        <input type="file" name="rc_proof" class="form-control">
                        @error('rc_proof')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <!-- RC Issue Date -->
                <div class="col-md-4">
                    <div class="mb-3">
                        <label>RC Issue Date</label>
                        @include('layouts.form.label', [
                            'required' => true,
                        ])
                        <input type="date" id="rc_issue_date" name="rc_issue_date" class="form-control"
                            value="{{ old('rc_issue_date') }}">
                        @error('rc_issue_date')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <!-- RC Expiry Date -->
                <div class="col-md-4">
                    <div class="mb-3">
                        <label>RC Expiry Date</label>
                        @include('layouts.form.label', [
                            'required' => true,
                        ])
                        <input type="date" id="rc_expiry_date" name="rc_expiry_date" class="form-control"
                            value="{{ old('rc_expiry_date') }}">
                        @error('rc_expiry_date')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <!-- Registration Number -->
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>Registration Number</label>
                        @include('layouts.form.label', [
                            'required' => true,
                        ])
                        <input type="text" placeholder="Enter registation number" name="registration_number"
                            class="form-control" value="{{ old('registration_number') }}">
                        @error('registration_number')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <!-- VIN -->
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>Vehicle Identification Number (VIN)</label>
                        @include('layouts.form.label', [
                            'required' => true,
                        ])
                        <input type="text" placeholder="Enter vin" name="vehicle_identification_number"
                            class="form-control" value="{{ old('vehicle_identification_number') }}">
                        @error('vehicle_identification_number')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <!-- Engine Number -->
                <div class="col-md-4">
                    <div class="mb-3">
                        <label>Engine Number</label>
                        @include('layouts.form.label', [
                            'required' => true,
                        ])
                        <input type="text" placeholder="Enter engine number" name="engine_number" class="form-control"
                            value="{{ old('engine_number') }}">
                        @error('engine_number')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
                <!-- Odometer Reading -->
                <div class="col-md-4">
                    <div class="mb-3">
                        <label>Odometer Reading</label>
                        @include('layouts.form.label', [
                            'required' => true,
                        ])
                        <input type="number" placeholder="Enter odometer reading" name="odometer_reading"
                            class="form-control" value="{{ old('odometer_reading') }}">
                        @error('odometer_reading')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <!-- Chassis Number -->
                <div class="col-md-4">
                    <div class="mb-3">
                        <label>Chassis Number</label>
                        @include('layouts.form.label', [
                            'required' => true,
                        ])
                        <input placeholder="Enter chassis number" type="text" name="chassis_number"
                            class="form-control" value="{{ old('chassis_number') }}">
                        @error('chassis_number')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <!-- Fuel Type -->
                <div class="col-md-4">

                    <div class="mb-3">
                        <label>Fuel Type</label>
                        @include('layouts.form.label', [
                            'required' => true,
                        ])
                        <select name="fuel_type" class="form-control">
                            <option value="">Select</option>
                            <option value="petrol" {{ old('fuel_type') == 'petrol' ? 'selected' : '' }}>Petrol</option>
                            <option value="diesel" {{ old('fuel_type') == 'diesel' ? 'selected' : '' }}>Diesel</option>
                            <option value="electric" {{ old('fuel_type') == 'electric' ? 'selected' : '' }}>Electric
                            </option>
                            <option value="hybrid" {{ old('fuel_type') == 'hybrid' ? 'selected' : '' }}>Hybrid</option>
                        </select>
                        @error('fuel_type')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
                <div class="col-md-4">

                    <!-- Transmission -->
                    <div class="mb-3">
                        <label>Transmission</label>
                        @include('layouts.form.label', [
                            'required' => true,
                        ])
                        <select name="transmission" class="form-control">
                            <option value="">Select</option>
                            <option value="manual" {{ old('transmission') == 'manual' ? 'selected' : '' }}>Manual</option>
                            <option value="automatic" {{ old('transmission') == 'automatic' ? 'selected' : '' }}>Automatic
                            </option>
                        </select>
                        @error('transmission')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <!-- Engine Capacity -->
                <div class="col-md-4">

                    <div class="mb-3">
                        <label>Engine Capacity (cc)</label>
                        @include('layouts.form.label', [
                            'required' => true,
                        ])
                        <input type="number" placeholder="Enter engine capacity" name="engine_capacity"
                            class="form-control" value="{{ old('engine_capacity') }}">
                        @error('engine_capacity')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <!-- Mileage -->
                <div class="col-md-4">
                    <div class="mb-3">
                        <label>Mileage</label>
                        @include('layouts.form.label', [
                            'required' => true,
                        ])
                        <input type="number" name="mileage" placeholder="Enter mileage" class="form-control"
                            value="{{ old('mileage') }}">
                        @error('mileage')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <!-- Notes -->
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>Notes</label>
                        @include('layouts.form.label', [
                            'required' => true,
                        ])
                        <textarea name="notes" placeholder="Enter note" class="form-control">{{ old('notes') }}</textarea>
                        @error('notes')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <!-- Status -->
                <div class="col-md-6">

                    <div class="mb-3">
                        <label>Status</label>
                        @include('layouts.form.label', [
                            'required' => true,
                        ])
                        <select name="is_active" class="form-control">
                            <option value="">Select Status</option>
                            <option value="1" {{ old('is_active') == '1' ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>Inactive</option>
                        </select>
                        @error('is_active')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

            </div>
            <!-- Submit -->
            <button type="submit" class="btn fw-semibold btn-primary">Add Vehicle</button>
            <a href="{{ route('admin.vehicles.index') }}" class="btn fw-semibold btn-secondary">Cancel</a>
        </form>
    </div>
@endsection
@section('scripts')
    <script>
        const issueDate = document.getElementById('rc_issue_date');
        const expiryDate = document.getElementById('rc_expiry_date');
        issueDate.addEventListener('change', function() {
            expiryDate.min = this.value;
            //clear expiry date if it's less than issue date
            if (expiryDate.value && expiryDate.value < this.value) {
                expiryDate.value = '';
            }
        });

        window.addEventListener('load', function() {
            if (issueDate.value) {
                expiryDate.min = issueDate.value;
            }
        });


        //
        // document.getElementById("vehicleForm").addEventListener("submit", function(e) {
        //     e.preventDefault();

        //     let formData = new FormData(this);

        //     fetch("/vehicles", {
        //             method: "POST",
        //             body: formData,
        //             headers: {
        //                 "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
        //             }
        //         })
        //         .then(res => res.json())
        //         .then(data => {
        //             if (data.success) {
        //                 Swal.fire({
        //                     icon: 'success',
        //                     title: 'Success',
        //                     text: data.message
        //                 });

        //                 // optional: reset form
        //                 document.getElementById("vehicleForm").reset();
        //             } else {
        //                 Swal.fire({
        //                     icon: 'error',
        //                     title: 'Error',
        //                     text: 'Something went wrong'
        //                 });
        //             }
        //         })
        //         .catch(error => {
        //             Swal.fire({
        //                 icon: 'error',
        //                 title: 'Error',
        //                 text: 'Server error occurred'
        //             });
        //         });
        // });
    </script>
@endsection
