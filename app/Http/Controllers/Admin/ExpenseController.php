<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\ExpenseDataTable;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use App\Models\Expense;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Validate;

class ExpenseController extends Controller
{
    //
    public function index(ExpenseDataTable $dataTable)
    {
        return $dataTable->render('admin.expenses.index');
    }
    public function create()
    {
        $vehicles = Vehicle::latest()->get();
        $categories = Category::latest()->get();
        return view('admin.expenses.create', compact('vehicles', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array',
            'items.*.vehicle_id' => 'required|exists:vehicles,id',
            'items.*.category_id' => [
                'required',
                Rule::exists('categories', 'id')->where(function ($query) {
                    $query->where('type', 'expense');
                }),
            ],
            'items.*.amount' => 'required|numeric|min:0',
            'items.*.date' => 'required|date',
            'items.*.description' => 'required|string',
        ]);
        // dd('Inserted');

        try {
            // Expense::create($validated);
            foreach ($validated['items'] as $item) {
                Expense::create($item);
            }
            return redirect()->route('admin.expenses.index')
                ->with('success', 'Expense added successfully');
        } catch (\Exception $e) {
            dd($e->getMessage());
        }
    }
    public function update(Request $request, Expense $expense, $id)
    {
        $expense = Expense::findOrFail($id);
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'category_id' => 'required|exists:categories,id',
            'amount' => 'required|numeric|min:0',
            'date' => 'required|date',
            'description' => 'required|string',
        ]);
        $validated['updated_by'] = Auth::id(); // v
        $expense->update($validated);
        return redirect()->route('admin.expenses.index')->with('success', "Expense updated successfully");
    }
    public function destroy($id)
    {
        Expense::findOrFail($id)->delete();
        return redirect()->back();
    }

    public function edit(Expense $expense, $id)
    {
        $expense = Expense::findOrFail($id);

        $vehicles = Vehicle::all();
        $categories = Category::all();
        return view('admin.expenses.edit', compact('expense', 'vehicles', 'categories'));
    }
}
