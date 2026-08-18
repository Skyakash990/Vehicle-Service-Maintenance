<?php

namespace App\Http\Controllers\Admin;

use App\Exports\usersVehicleExport;
use App\Exports\VehicleExport;
use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\Service;
use App\Models\User;
use App\Models\Vehicle;
use Barryvdh\DomPDF\Facade\Pdf;
use Barryvdh\DomPDF\PDF as DomPDFPDF;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class VehicleController extends Controller
{
    //
    public function index()
    {
        $vehicles = Vehicle::latest()->get();
        return view('admin.vehicles.index', compact('vehicles'));
    }
    /* public function index(VehiclesDataTable $dataTable)
    {
        return $dataTable->render('admin.vehicles.index');
    } */

    public function create()
    {
        $users = User::all();
        return view('admin.vehicles.create', compact('users'));
    }
    public function downloadPdf(Vehicle $vehicle)
    {
        $vehicle->load(['expenses.category', 'services.category']);
        $totalExpenseAmount = $vehicle->expenses->sum('amount');
        $totalServiceCost = $vehicle->services->sum('cost');

        $pdf = Pdf::loadView('admin.vehicles.pdf', compact(
            'vehicle',
            'totalExpenseAmount',
            'totalServiceCost'
        ));
        return $pdf->stream('vehicle-details.pdf');
    }

    public function vehiclePdf(Request $request)
    {
        if ($request->select_all) {
            $vehicles = Vehicle::all(); // or apply filters
        } else {
            $ids = explode(',', $request->ids);
            $vehicles = Vehicle::whereIn('id', $ids)->get();
        }
        // $ids = explode(',', $request->ids);
        // $vehicles = Vehicle::whereIn('id', $ids)->get();
        $pdf = Pdf::loadView('admin.vehicles.vehiclespdf', compact('vehicles'));
        $pdf->setPaper('A4', 'landscape');
        return $pdf->download('vehicles.pdf');
    }

    public function downloadExcel(Vehicle $vehicle)
    {
        //load relation 
        $vehicle->load(['expenses.category', 'services.category']);
        //Calculates totals
        $totalExpenseAmount = $vehicle->expenses->sum('amount');
        $totalServiceCost = $vehicle->services->sum('cost');

        //return Excel download instead of pdf
        return Excel::download(
            new VehicleExport($vehicle, $totalExpenseAmount, $totalServiceCost),
            'vehicle-details.xlsx'
        );
    }

    public function vehicleExcel(Request $request)
    {
        if ($request->select_all) {
            return Excel::download(
                new usersVehicleExport($request->select_all),
                'vehicles.xlsx'
            );
        }
        if (!$request->ids) {
            return back()->with('error', 'No vehicles selected');
        }
        $ids = explode(',', $request->ids);

        return Excel::download(
            new usersVehicleExport($request->select_all, $request->ids),
            'vehicles.xlsx'
        );
    }
    //Mass delete
        public function massDelete(Request $request)
        {
            if ($request->has('select_all')) {
                Vehicle::query()->delete();
                return response()->json([
                    'message' => 'All vehicles deleted successfully'
                ]);
            }
            if ($request->has('ids')) {
                $ids = $request->ids;
                if (is_string($ids)) {
                    $ids = explode(',', $ids);
                }
            }
            Vehicle::whereIn('id', $ids)->delete();
            return response()->json([
                'message' => 'selected vehicles deleted successfully'
            ]);
            return response()->json([
                'message' => 'No data received'
            ], 400);
        }

    public function store(Request $request)
    {
        //validation check
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'vehicle_type' => 'required|string|max:100',
            'owner_name' => 'required|string|max:100',
            'brand' => 'required|string|max:100',
            'model' => 'required|string|max:100',
            'odometer_reading' => 'required|integer|min:0',
            'vehicle_purchase_date' => 'required|date',

            'rc_proof' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'rc_issue_date' => 'required|date',
            'rc_expiry_date' => 'required|date|after_or_equal:rc_issue_date',

            'registration_number' => 'required|string|max:50|unique:vehicles,registration_number',

            'vehicle_identification_number' => 'required|string|max:100',
            'engine_number' => 'required|string|max:100',
            'chassis_number' => 'required|string|max:100',

            'fuel_type' => 'required|in:petrol,diesel,electric,hybrid',
            'transmission' => 'required|in:manual,automatic',

            'engine_capacity' => 'required|integer|min:0',
            'mileage' => 'required|integer|min:0',

            'notes' => 'required|string',
            'is_active' => 'required|boolean',
        ]);

        // Handle file upload
        if ($request->hasFile('rc_proof')) {
            $validated['rc_proof'] = $request->file('rc_proof')->store('rc_proofs', 'public');
        }
        // $validated['user_id'] = Auth::id();
        Vehicle::create($validated);
        return redirect()->route('admin.vehicles.index')->with('success', 'Vehicle added successfully');
    }

    public function destroy($id)
    {
        $vehicle = Vehicle::find($id);

        if (!$vehicle) {
            return response()->json([
                'success' => false,
                'message' => 'Vehicle not found'
            ], 404);
        }

        $vehicle->delete();

        return response()->json([
            'success' => true,
            'message' => 'Vehicle deleted successfully'
        ]);
    }
    public function edit(Vehicle $vehicle)
    {
        return view('admin.vehicles.edit', compact('vehicle'));
    }

    public function editData($id)
    {
        $vehicle = Vehicle::findOrFail($id);

        return response()->json($vehicle);
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $validated = $request->validate([
            'vehicle_type' => 'required|string|max:100',
            'owner_name' => 'required|string|max:100',
            'brand' => 'required|string|max:100',
            'model' => 'required|string|max:100',

            'vehicle_purchase_date' => 'nullable|date',

            'rc_proof' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'rc_issue_date' => 'required|date',
            'rc_expiry_date' => 'required|date|after_or_equal:rc_issue_date',

            'registration_number' => 'required|string|max:50|unique:vehicles,registration_number,' . $vehicle->id,

            'vehicle_identification_number' => 'nullable|string|max:100',
            'engine_number' => 'required|string|max:100',
            'chassis_number' => 'required|string|max:100',

            'fuel_type' => 'required|in:petrol,diesel,electric,hybrid',
            'transmission' => 'required|in:manual,automatic',

            'engine_capacity' => 'required|integer|min:0',
            'mileage' => 'required|integer|min:0',

            'notes' => 'required|string',
            'is_active' => 'required|boolean',
        ]);
        //if new file is uploaded, delete old one and store new one
        if ($request->hasFile('rc_proof')) {
            if ($vehicle->rc_proof && Storage::disk('public')->exists($vehicle->rc_proof)) {
                Storage::disk('public')->delete($vehicle->rc_proof);
            }
            //store new file in public rc_proofs directory and save path in database
            $validated['rc_proof'] = $request->file('rc_proof')->store('rc_proofs', 'public');
        }
        $vehicle->update($validated);
        return redirect()->route('admin.vehicles.index')->with('success', 'Vehicle updated successfully');
    }

    public function info($id)
    {
        $vehicle = Vehicle::with([
            'services.category',
            'expenses.category'
        ])->findOrFail($id);

        $totalServiceCost = $vehicle->services->sum('cost');
        $totalExpenseAmount = $vehicle->expenses->sum('amount');

        $totalSpent = $totalServiceCost + $totalExpenseAmount;
        return view('admin.vehicles.vehicleinfo', compact(
            'vehicle',
            'totalServiceCost',
            'totalExpenseAmount',
            'totalSpent'
        ));
    }


    public function data()
    {
        $vehicles = Vehicle::with('user')->select([
            'id',
            'user_id',
            'vehicle_type',
            'brand',
            'model',
            'owner_name',
            'vehicle_purchase_date',
            'rc_proof',
            'registration_number',
        ]);

        return DataTables::of($vehicles)
            ->setRowId(function ($row) {
                return 'row_' . $row->id;
            })
            ->editColumn('vehicle_purchase_date', function ($row) {
                return $row->vehicle_purchase_date->format('d-m-Y');
            })

            ->addIndexColumn()
            // ->editColumn('vehicle_type', function ($row) {
            //     return "HP -$row->vehicle_type";
            // })
            ->addColumn('owner', function ($row) {
                return $row->owner_name ?? $row->user->name;
            })
            ->addColumn('action', function ($row) {
                $editUrl = route('admin.vehicles.edit', $row->id);
                $deleteUrl = route('admin.vehicles.destroy', $row->id);
                $vehicleInfo = route('admin.vehicles.vehicleinfo', $row->id);

                return '
                        <a href="' . $vehicleInfo . '" class="btn fw-semibold btn-sm btn-warning">View</a>
                        <a href="' . $editUrl . '" class="btn fw-semibold btn-sm btn-primary">
                            Edit
                        </a>

                        <button class="btn btn-sm fw-semibold btn-danger deleteBtn" data-url="' . $deleteUrl . '">
                            Delete
                         </button>
                         ';
            })
            ->rawColumns(['action'])
            ->make(true);
    }
}
