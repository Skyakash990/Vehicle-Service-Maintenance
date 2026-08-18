@extends('layouts.admin.main')
@section('title', 'Create Service')

@section('content')
    <h5>Add Service</h5>
    <form id="serviceForm" action="{{ route('admin.services.store') }}" method="post">
        @csrf
        <!-- Form fields will go here -->
        <div class="row g-2">
            <div class="col-md-6">

                <div class="mb-3">
                    <label for="">Vehicle <small
                            class="{{ $errors->has('vehicle_id') ? 'text-danger' : 'text-dark' }}">
                            *
                        </small></label>

                    <select name="vehicle_id" value="{{ old('vehicle_id') }}" id="vehicleSelect" class="form-control">
                        <option value="">Select Vehicle</option>
                        @foreach ($vehicles as $vehicle)
                            <option value="{{ $vehicle->id }}" data-owner="{{ $vehicle->owner_name }}"
                                {{ old('vehicle_id') == $vehicle->id ? 'selected' : '' }}>
                                {{ $vehicle->brand }}-- {{ $vehicle->model }}
                            </option>
                        @endforeach
                    </select>
                    @error('vehicle_id')
                        <small class="text-danger"> {{ $message }} </small>
                    @enderror
                </div>
            </div>

            <div class="col-md-6">
                <div class="mb-3">
                    <label>Owner Name</label>
                    <input type="text" id="ownerInput" class="form-control" readonly>
                </div>
            </div>

            <div class="col-md-6">
                <div class="mb-3">
                    <label for="category_id">Category Type<small
                            class="{{ $errors->has('category_id') ? 'text-danger' : 'text-dark' }}">
                            *
                        </small></label></label>
                    <select name="category_id" id="caegory_id" class="form-control">
                        <option value="">Select Service Type</option>
                        @foreach ($serviceCategories as $service_cat)
                            <option value="{{ $service_cat->id }}"
                                {{ old('category_id') == $service_cat->id ? 'selected' : '' }}>
                                {{ $service_cat->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <small class="text-danger"> {{ $message }} </small>
                    @enderror
                </div>
            </div>
            <div class="col-md-6">

                <div class="mb-3">
                    <label for="start_service_date">Start Service Date<small
                            class="{{ $errors->has('start_service_date') ? 'text-danger' : 'text-dark' }}">
                            *
                        </small></label></label>
                    <input type="date" id="start_service_date" value="{{ old('start_service_date') }}"
                        name="start_service_date" class="form-control">
                    @error('start_service_date')
                        <small class="text-danger"> {{ $message }} </small>
                    @enderror
                </div>
            </div>
            <div class="col-md-6">

                <div class="mb-3">
                    <label for="end_service_date">End Service Date<small
                            class="{{ $errors->has('end_service_date') ? 'text-danger' : 'text-dark' }}">
                            *
                        </small></label></label>
                    <input type="date" value="{{ old('end_service_date') }}" name="end_service_date"
                        id="end_service_date" class="form-control">
                    @error('end_service_date')
                        <small class="text-danger"> {{ $message }} </small>
                    @enderror
                </div>
            </div>


            <div class="col-md-12">
                <div class="mb-3">
                    <label for="description">Description<small
                            class="{{ $errors->has('description') ? 'text-danger' : 'text-dark' }}">
                            *
                        </small></label></label>
                    <textarea name="description" placeholder="Enter description" id="description" class="form-control">{{ old('description') }}</textarea>
                    @error('description')
                        <small class="text-danger"> {{ $message }} </small>
                    @enderror
                </div>
            </div>

            <div class="col-md-6">
                <div class="mb-3">
                    <label for="service_center">Service Center<small
                            class="{{ $errors->has('service_center') ? 'text-danger' : 'text-dark' }}">
                            *
                        </small></label></label>
                    <input type="text" placeholder="Enert service station" value="{{ old('service_center') }}"
                        name="service_center" id="service_center" class="form-control">
                    @error('service_center')
                        <small class="text-danger"> {{ $message }} </small>
                    @enderror
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="status">Status<small
                            class="{{ $errors->has('status') ? 'text-danger' : 'text-dark' }}">
                            *
                        </small></label></label>
                    <select name="status" id="status" class="form-control">
                        <option value="" >Select status</option>
                        <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="in_progress" {{ old('status') == 'in_progress' ? 'selected' : '' }}>In Progress
                        </option>
                        <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                    @error('status')
                        <small class="text-danger"> {{ $message }} </small>
                    @enderror
                </div>
            </div>

            <div class="col-md-6">
                <div class="mb-3">
                    <label for="cost">Cost<small
                            class="{{ $errors->has('cost') ? 'text-danger' : 'text-dark' }}">
                            *
                        </small></label></label>
                    <input type="number" placeholder="Enter cost" value="{{ old('cost') }}" name="cost"
                        id="cost" class="form-control" step="0.01">
                    @error('cost')
                        <small class="text-danger"> {{ $message }} </small>
                    @enderror
                </div>
            </div>
            <div>
                <button type="submit" class="btn fw-semibold btn-primary">Add Vehicle Service</button>
                <a href="{{ route('admin.services.index') }}" class="btn fw-semibold btn-secondary">Cancel</a>
            </div>
        </div>
    </form>
@endsection

@section('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            $('#vehicleSelect').on('change', function() {
                let ownerName = $(this).find(':selected').data('owner');
                $('#ownerInput').val(ownerName || '');
            })
        })

        const start_service_date = document.getElementById('start_service_date');
        const end_service_date = document.getElementById('end_service_date');
        start_service_date.addEventListener('change', function() {
            end_service_date.min = this.value;
            //clear expiry date if it's less than issue date
            if (end_service_date.value && end_service_date.value < this.value) {
                end_service_date.value = '';
            }
        });

        window.addEventListener('load', function() {
            if (start_service_date.value) {
                end_service_date.min = start_service_date.value;
            }
        });
    </script>
@endsection
