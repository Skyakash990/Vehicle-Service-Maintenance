@extends('layouts.admin.main')
@section('title', 'Create Reminders')
@section('styles')

@endsection

@section('content')
    <div class="container">
        <h3>Reminder</h3>
        <form id="reminderForm" action="" method="POST">
            @csrf
            <div class="row g-3">
                <!-- Vehicle -->
                <div class="col-md-6">
                    <label class="form-label">Vehicle<span class="text-danger">*</span></label>
                    <select name="vehicle_id" value="{{ old('vehicle_id') }}" class="form-control">
                        <option value="">Select Vehicle</option>
                        @foreach ($vehicles as $vehicle)
                            <option value="{{ $vehicle->id }}" data-owner="{{ $vehicle->owner_name ?? '' }}">
                                {{ $vehicle->registration_number }}
                            </option>
                        @endforeach
                    </select>
                    @error('vehicle_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                {{-- status --}}
                <div class="col-md-6">
                    <label class="form-label">Status<span class="text-danger">*</span></label>
                    <select name="status" class="form-control" value="{{old('status')}}" id="">
                        <option value="pending" {{old('status')=='pending'?'selected':''}}>Pending</option>
                        <option value="sent" {{old('status')=='sent'?'selected':''}}>Sent</option>
                        <option value="done" {{old('status')=='done'?'selected':''}}>Done</option>
                    </select>
                </div>
                <!-- Type -->
                <div class="col-md-6">
                    <label class="form-label">Reminder Type <span class="text-danger">*</span></label>
                    <select name="type" class="form-control">
                        <option value="">Select Type</option>
                        <option value="service" {{ old('type') == 'service' ? 'selected' : '' }}>Service</option>
                        <option value="insurance" {{ old('type') == 'insurance' ? 'selected' : '' }}>Insurance</option>
                        <option value="rc" {{ old('type') == 'rc' ? 'selected' : '' }}>RC</option>
                        <option value="custom" {{ old('type') == 'custom' ? 'selected' : '' }}>Custom</option>
                    </select>
                    @error('type')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <!-- Reminder Date -->
                <div class="col-md-6">
                    <label class="form-label">Reminder Date <span class="text-danger">*</span></label>
                    <input type="datetime-local" name="reminder_date" value="{{ old('reminder_date') }}"
                        class="form-control">
                    @error('reminder_date')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <!-- Title -->
                <div class="col-md-6">
                    <label class="form-label">Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" value="{{ old('title') }}" class="form-control"
                        placeholder="Enter title">
                    @error('title')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <!-- Message -->
                <div class="col-md-6">
                    <label class="form-label">Message <span class="text-danger">*</span></label>
                    <textarea name="message" rows="3" class="form-control" placeholder="Enter reminder message">{{ old('message') }}</textarea>
                    @error('message')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <!-- Submit Button -->
                <div class="col-md-12">
                    <button type="submit" class="btn btn-primary">
                        Send Reminder
                    </button>
                    <a href="{{ route('admin.reminders.index') }}" class="btn btn-secondary">Cancel</a>
                </div>

            </div>
        </form>
    </div>
@endsection

@section('scripts')

    <script>
        $(document).on('submit', '#reminderForm', function(e) {
            e.preventDefault();
            let url = "{{ route('admin.reminders.store') }}";
            let data = $(this).serialize();
            $.ajax({
                type: "POST",
                url: url,
                data: data,
                dataType: "json",
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Reminder created successfully',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = "{{ route('admin.reminders.index') }}";
                    });
                },

                error: function(xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        let errorMsg = '';

                        $.each(errors, function(key, value) {
                            errorMsg += value[0] + '\n';
                        });

                        alert(errorMsg);
                    } else {
                        alert('Something went wrong');
                    }
                }
            });
        })
    </script>
    <script>
        document.getElementById('vehicle_id').addEventListener('change', function() {
            let selectedOption = this.options[this.selectedIndex];
            let ownerName = selectedOption.getAttribute('data-owner');
            document.getElementById('owner_name').innerText = ownerName ?? '-';
        });
    </script>

@endsection
