@extends('layouts.admin.main')
@section('title', 'Update')
@section('styles')

@endsection

@section('content')
    <div class="container">
        <form id="updateReminderForm" method="POST">
            @csrf
            @method('PUT')
            <!-- hidden field for edit through ajax  -->
            <input type="hidden" name="id" value="{{ $reminder->id }}">
            <div class="row g-3">
                <!-- Vehicle -->
                <div class="col-md-6">
                    <label class="form-label">Vehicle</label>
                    <select name="vehicle_id" value="{{ old('vehicle_id') }}" class="form-control">
                        <option value="">Select Vehicle</option>
                        @foreach ($vehicles as $vehicle)
                            <option value="{{ $vehicle->id }}"
                                {{ old('vehicle_id', $reminder->vehicle_id) == $vehicle->id ? 'selected' : '' }}>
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
                    <select name="status" class="form-control" id="">
                        <option value="pending" {{old('status',$reminder->status)=='pending'?'selected':''}}>Pending</option>
                        <option value="sent" {{old('status',$reminder->status)=='sent'?'selected':''}}>Sent</option>
                        <option value="done" {{old('status',$reminder->status)=='done'?'selected':''}}>Done</option>
                    </select>
                </div>
                <!-- Type -->
                <div class="col-md-6">
                    <label class="form-label">Reminder Type <span class="text-danger">*</span></label>
                    <select name="type" class="form-control">
                        <option value="">Select Type</option>
                        <option value="service" {{ old('type', $reminder->type) == 'service' ? 'selected' : '' }}>Service
                        </option>
                        <option value="insurance" {{ old('type', $reminder->type) == 'insurance' ? 'selected' : '' }}>
                            Insurance</option>
                        <option value="rc" {{ old('type', $reminder->type) == 'rc' ? 'selected' : '' }}>RC</option>
                        <option value="custom" {{ old('type', $reminder->type) == 'custom' ? 'selected' : '' }}>Custom
                        </option>
                    </select>
                    @error('type')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <!-- Reminder Date -->
                <div class="col-md-6">
                    <label class="form-label">Reminder Date <span class="text-danger">*</span></label>
                    <input type="datetime-local" name="reminder_date"
                        value="{{ old('reminder_date', $reminder->reminder_date) }}" class="form-control">
                    @error('reminder_date')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <!-- Title -->
                <div class="col-md-6">
                    <label class="form-label">Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" value="{{ old('title', $reminder->title) }}" class="form-control"
                        placeholder="Enter title">
                    @error('title')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <!-- Message -->
                <div class="col-md-6">
                    <label class="form-label">Message <span class="text-danger">*</span></label>
                    <textarea name="message" rows="3" class="form-control" placeholder="Enter reminder message">{{ old('message', $reminder->message) }}</textarea>
                    @error('message')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <!-- Submit Button -->
                <div class="col-md-12">
                    <button type="submit" class="btn btn-primary">
                        Update Reminder
                    </button>
                    <a href="{{ route('admin.reminders.index') }}" class="btn btn-secondary">Cancel</a>
                </div>

            </div>
        </form>
    </div>
@endsection

@section('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).on('submit', '#updateReminderForm', function(e) {
            e.preventDefault();
            let form = $(this);
            let url = "{{ route('admin.reminders.update', $reminder->id) }}";

            $.ajax({
                type: "POST",
                url: url,
                data: form.serialize(),
                dataType: "json",
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Reminder updated successfully',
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
@endsection
