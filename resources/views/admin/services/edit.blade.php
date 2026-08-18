@extends('layouts.admin.main')
@section('title', 'Update Service')

@section('content')
    <h5>Update Service</h5>
    <form action="{{ route('admin.services.update', $service->id) }}" method="post">
        @csrf
        @method('PUT')
        <!-- Form fields will go here -->
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="">Vehicle</label>
                    @include('layouts.form.label', [
                        'required' => true,
                    ])
                    <select name="vehicle_id" value="{{ old('vehicle_id', $service->vehicle_id) }}" id=""
                        class="form-control">
                        <option value="">Select Vehicle</option>
                        @foreach ($vehicles as $vehicle)
                            <option value="{{ $vehicle->id }}"
                                {{ old('vehicle_id', $service->vehicle_id) == $vehicle->id ? 'selected' : '' }}>
                                {{ $vehicle->brand }} {{ $vehicle->model }}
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
                    <label for="start_service_date">Start Service Date</label>
                    @include('layouts.form.label', [
                        'required' => true,
                    ])
                    <input type="date"
                        value="{{ old('start_service_date', optional($service->start_service_date)->format('Y-m-d')) }}"
                        name="start_service_date" id="start_service_date" class="form-control">
                    @error('start_service_date')
                        <small class="text-danger"> {{ $message }} </small>
                    @enderror
                </div>
            </div>

            <div class="col-md-6">
                <div class="mb-3">
                    {{-- {{dd($service->end_service_date)}} --}}
                    <label for="end_service_date">End Service Date</label>
                    @include('layouts.form.label', [
                        'required' => true,
                    ])
                    <input type="date"
                        value="{{ old('end_service_date', optional($service->end_service_date)->format('Y-m-d')) }}"
                        name="end_service_date" id="end_service_date" class="form-control">
                    @error('end_service_date')
                        <small class="text-danger"> {{ $message }} </small>
                    @enderror
                </div>
            </div>

            <div class="col-md-6">
                <div class="mb-3">
                    <label for="category_id">Category Type</label>
                    @include('layouts.form.label', [
                        'required' => true,
                    ])
                    <select name="category_id" id="caegory_id" class="form-control">
                        <option value="">Select Service Type</option>
                        @foreach ($serviceCategories as $service_cat)
                            <option value="{{ $service_cat->id }}"
                                {{ old('category_id',$service->category_id) == $service_cat->id ? 'selected' : '' }}>
                                {{ $service_cat->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <small class="text-danger"> {{ $message }} </small>
                    @enderror
                </div>
            </div>

            <div class="col-md-12">
                <div class="mb-3">
                    <label for="description">Description</label>
                    @include('layouts.form.label', [
                        'required' => true,
                    ])
                    <textarea name="description" id="description" class="form-control">{{ old('description', $service->description) }}</textarea>
                    @error('description')
                        <small class="text-danger"> {{ $message }} </small>
                    @enderror
                </div>
            </div>

            <div class="col-md-6">
                <div class="mb-3">
                    <label for="service_center">Service Center</label>
                    @include('layouts.form.label', [
                        'required' => true,
                    ])
                    <input type="text" value="{{ old('service_center', $service->service_center) }}"
                        name="service_center" id="service_center" class="form-control">
                    @error('service_center')
                        <small class="text-danger"> {{ $message }} </small>
                    @enderror
                </div>
            </div>

            <div class="col-md-6">
                <div class="mb-3">
                    <label for="status">Status</label>
                    @include('layouts.form.label', [
                        'required' => true,
                    ])
                    <select name="status" id="status" class="form-control">
                        <option value="pending" {{ old('status', $service->status) == 'pending' ? 'selected' : '' }}>
                            Pending
                        </option>
                        <option value="in_progress"
                            {{ old('status', $service->status) == 'in_progress' ? 'selected' : '' }}>In Progress
                        </option>
                        <option value="completed" {{ old('status', $service->status) == 'completed' ? 'selected' : '' }}>
                            Completed</option>
                        <option value="cancelled" {{ old('status', $service->status) == 'cancelled' ? 'selected' : '' }}>
                            Cancelled</option>
                    </select>
                    @error('status')
                        <small class="text-danger"> {{ $message }} </small>
                    @enderror
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="cost">Cost</label>
                    @include('layouts.form.label', [
                        'required' => true,
                    ])
                    <input type="number" value="{{ old('cost', $service->cost) }}" name="cost" id="cost"
                        class="form-control" step="0.01">
                    @error('cost')
                        <small class="text-danger"> {{ $message }} </small>
                    @enderror
                </div>
            </div>
            <div>
                <button type="submit" class="btn btn-primary">Update Vehicle Service</button>
                <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </div>
    </form>
@endsection

@section('scripts')
    <script>
        const start_service_date = document.getElementById('start_service_date');
        const end_service_date = document.getElementById('end_service_date');
        start_service_date.addEventListener('change', function() {
            end_service_date.min = this.value;
            //clear expiry date if it's less than issue date
            if (end_service_date.value && end_service_date.value < this.value) {
                end_service_date.value = '';
            }
        });
    </script>
@endsection
