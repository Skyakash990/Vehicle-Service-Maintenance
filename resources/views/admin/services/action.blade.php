<a href="{{ route('admin.services.edit', $service->id) }}" class="btn fw-semibold btn-sm btn-primary">
    Edit
</a>

<button class="btn btn-sm fw-semibold btn-danger deleteBtn" 
    data-url="{{ route('admin.services.destroy', $service->id) }}">
    Delete
</button>