<a href="{{ route('admin.expenses.edit', $expense->id) }}" class="btn fw-semibold btn-sm btn-primary">
    Edit
</a>

<button class="btn btn-sm fw-semibold btn-danger deleteBtn" 
    data-url="{{ route('admin.expenses.destroy', $expense->id) }}">
    Delete
</button>