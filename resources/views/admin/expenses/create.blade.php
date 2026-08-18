@extends('layouts.admin.main')
@section('title', 'Add Expense')

@section('content')
    <div class="container">
        <h4 class="mb-4">Add Expense</h4>

        <form action="{{ route('admin.expenses.store') }}" method="POST">
            @csrf

            @php
                $items = old('items', [0 => []]); // default 1 row
            @endphp

            <div id="repeater">
                @foreach ($items as $i => $item)
                    <div class="card p-3 mb-3 entry-card">
                        <div class="row g-3 entry">

                            <!-- Vehicle -->
                            <div class="col-md-6">
                                <label>Vehicle</label>
                                @include('layouts.form.label', [
                                    'required' => true,
                                ])
                                <select name="items[{{ $i }}][vehicle_id]" class="form-control">
                                    <option value="">Select Vehicle</option>
                                    @foreach ($vehicles as $vehicle)
                                        <option value="{{ $vehicle->id }}"
                                            {{ old("items.$i.vehicle_id") == $vehicle->id ? 'selected' : '' }}>
                                            {{ $vehicle->model ?? $vehicle->vehicle_number }}
                                        </option>
                                    @endforeach
                                </select>

                                @error("items.$i.vehicle_id")
                                    <small class="text-danger">The vehicle field is required</small>
                                @enderror
                            </div>

                            <!-- Category -->
                            <div class="col-md-6">
                                <label>Category</label>
                                @include('layouts.form.label', [
                                    'required' => true,
                                ])
                                <select name="items[{{ $i }}][category_id]" class="form-control">
                                    <option value="">Select Category</option>
                                    @foreach ($categories as $category)
                                        @if ($category->type === 'expense')
                                            <option value="{{ $category->id }}"
                                                {{ old("items.$i.category_id") == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endif
                                    @endforeach
                                </select>

                                @error("items.$i.category_id")
                                    <small class="text-danger">The category field is required</small>
                                @enderror
                            </div>

                            <!-- Amount -->
                            <div class="col-md-6">
                                <label>Amount</label>
                                @include('layouts.form.label', [
                                    'required' => true,
                                ])
                                <input type="number" name="items[{{ $i }}][amount]"
                                    value="{{ old("items.$i.amount") }}" class="form-control">

                                @error("items.$i.amount")
                                    <small class="text-danger">The amount field is required</small>
                                @enderror
                            </div>

                            <!-- Date -->
                            <div class="col-md-6">
                                <label>Date</label>
                                @include('layouts.form.label', [
                                    'required' => true,
                                ])
                                <input type="date" name="items[{{ $i }}][date]"
                                    value="{{ old("items.$i.date") }}" class="form-control">

                                @error("items.$i.date")
                                    <small class="text-danger">The date field is required</small>
                                @enderror
                            </div>

                            <!-- Description -->
                            <div class="col-md-6">
                                <label>Description</label>
                                <input type="text" name="items[{{ $i }}][description]"
                                    value="{{ old("items.$i.description") }}" class="form-control">
                                    @error("items.$i.description")
                                    <small class="text-danger">The description field is required</small>
                                @enderror
                            </div>

                            <!-- Buttons -->
                            <div class="col-md-6 d-flex gap-3 align-items-end justify-content-end">
                                <button type="button" class="btn btn-success btn-add">Add</button>
                                <button type="button"
                                    class="btn btn-danger btn-remove {{ $i == 0 ? 'd-none' : '' }}">-</button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-3">
                <button type="submit" class="btn fw-bolder btn-primary">
                    Save Expense
                </button>
                <a href="{{ route('admin.expenses.index') }}" class="btn fw-bolder btn-secondary">cancel</a>
            </div>
        </form>
    </div>
@endsection
@section('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(function() {
            let index = 1;

            function updateButtons() {
                let cards = $('.entry-card');
                cards.each(function(index) {
                    let removeBtn = $(this).find('.btn-remove');

                    if (index === 0) {
                        removeBtn.addClass('d-none'); // first row → hide
                    } else {
                        removeBtn.removeClass('d-none'); // others → show
                    }
                });
            }

            $(document).on('click', '.btn-add', function() {
                let current = $(this).closest('.entry-card');
                let clone = current.clone();

                clone.attr('data-index', index);
                clone.find('input, select').each(function() {
                    let name = $(this).attr('name');

                    if (name) {
                        name = name.replace(/\d+/, index);
                        $(this).attr('name', name).val('');
                    }
                });
                $('#repeater').append(clone);
                index++;
                updateButtons();
            });

            $(document).on('click', '.btn-remove', function() {
                $(this).closest('.entry-card').remove();
                updateButtons();
            });

            // initial check
            updateButtons();
        });
    </script>
@endsection
