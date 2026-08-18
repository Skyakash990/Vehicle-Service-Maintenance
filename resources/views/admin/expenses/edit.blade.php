@extends('layouts.admin.main')
@section('title', 'Edit Expense')

@section('content')
    <div class="container">
        <h4 class="mb-4">Add Expense</h4>

        <form action="{{ route('admin.expenses.update', ['id' => $expense->id]) }}" method="POST">
            @csrf
            @method('PUT')
        
            <div id="repeater">
              
                    <div class="card p-3 mb-3 entry-card">
                        <div class="row g-3 entry">

                            <!-- Vehicle -->
                            <div class="col-md-6">
                                <label>Vehicle</label>
                                @include('layouts.form.label', [
                                    'required' => true,
                                ])
                                <select name="vehicle_id" class="form-control">
                                    <option value="">Select Vehicle</option>
                                    @foreach ($vehicles as $vehicle)
                                        <option value="{{ $vehicle->id }}"
                                            {{ old('vehicle_id', $expense->vehicle_id ?? '') == $vehicle->id ? 'selected' : '' }}>
                                            {{ $vehicle->model ?? $vehicle->vehicle_number }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('vehicle_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <!-- Category -->
                            <div class="col-md-6">
                                <label>Category</label>
                                @include('layouts.form.label', [
                                    'required' => true,
                                ])
                                <select name="category_id" class="form-control">
                                    <option value="">Select Category</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ old('category_id', $expense->category_id ?? '') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('category_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <!-- Amount -->
                            <div class="col-md-6">
                                <label>Amount</label>
                                @include('layouts.form.label', [
                                    'required' => true,
                                ])
                                <input type="number" name="amount" value="{{ old('amount', $expense->amount) }}"
                                    class="form-control">

                                @error('amount')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <!-- Date -->
                            <div class="col-md-6">
                                <label>Date</label>
                                @include('layouts.form.label', [
                                    'required' => true,
                                ])
                                <input type="date" name="date"
                                    value="{{ old('date', $expense->date ? $expense->date->format('Y-m-d') : '') }}"
                                    class="form-control">

                                @error('date')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <!-- Description -->
                            <div class="col-md-6">
                                <label>Description</label>
                                <input type="text" name="description"
                                    value="{{ old("description") }}" class="form-control">
                            </div>
                            @error('description')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
          
            </div>

            <div class="mt-3">
                <button type="submit" class="btn fw-bolder btn-primary">
                    Save Expense
                </button>
                <a href="{{ route('admin.expenses.index') }}" class="btn fw-semibold btn-secondary">cancel</a>
            </div>
        </form>
    </div>
@endsection
@section('scripts')
    @if (session('success'))
        <script script>
            Swal.fire({
                icon: 'success',
                title: "{{ session('success') }}",
                timer: 2000,
                showConfirmButton: false
            });
        </script>
    @endif
@endsection
