<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\DataTables\UsersDataTable;
use App\Models\Category;
use App\Models\User;
use Illuminate\Validation\Rule;

class ServiceController extends Controller
{
    //
    public function index(UsersDataTable $dataTable)
    {
        return $dataTable->render('admin.services.index');
    }

    public function create()
    {
        $serviceCategories = Category::where('type', 'service')->get();
        $vehicles = Vehicle::all();
        return view('admin.services.create', compact('vehicles', 'serviceCategories'));
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where(function ($query) {
                    $query->where('type', 'service');
                }),
            ],
            'start_service_date' => 'required|date',
            'end_service_date' => 'required|date',
            'description' => 'required|string',
            'service_center' => 'required|string|max:255',
            'status' => 'required|in:pending,completed,cancelled,in_progress',
            'cost' => 'required|numeric',
        ]);
        $validated['created_by'] = Auth::id();
        // dd($validated);
        Service::create($validated);
        return redirect()->route('admin.services.index')->with('success', 'Service Added successfully.');
    }

    public function edit($id)
    {
        $service = Service::findOrFail($id);
        $serviceCategories = Category::where('type', 'service')->get();
        $vehicles = Vehicle::all();
        return view('admin.services.edit', compact('service', 'vehicles', 'serviceCategories'));
    }

    public function update(Request $request, Service $service)
    {

        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where(function ($query) {
                    $query->where('type', 'service');
                }),
            ],
            'start_service_date' => 'required|date',
            'end_service_date' => 'required|date|after_or_equal:start_service_date',
            'description' => 'required|string',
            'service_center' => 'required|string|max:255',
            'status' => 'required|in:pending,completed,cancelled,in_progress',
            'cost' => 'required|decimal:0,2|min:0',
        ]);
        // dd('skdks'); 
        $validated['updated_by'] = Auth::id(); // v
        $service->update($validated);
        return redirect()->route('admin.services.index')->with('success', 'Service updated successfully.');
    }
    public function destroy(Service $service)
    {
        Service::find($service->id)->delete();
        // $service->delete($service->id);
        return response()->json([
            'success' => true,
            'message' => 'Service deleted successfully'
        ]);
    }
}
