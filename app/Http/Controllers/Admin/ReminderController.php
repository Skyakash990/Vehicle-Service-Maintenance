<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reminder;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReminderController extends Controller
{
    //
    public function index()
    {
        $reminders = Reminder::with(['vehicle', 'user'])->latest()->paginate(5);
        // dd($reminders);
        return view('admin.reminders.index', compact('reminders'));
    }
    public function create()
    {
        $vehicles = Vehicle::all();
        return view('admin.reminders.create', compact('vehicles'));
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'type' => 'required|in:service,insurance,rc,custom',
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'reminder_date' => 'required|date',
            'status'=>'required|in:pending,sent,done'
        ]);
        $vehicle = Vehicle::findOrFail($request->vehicle_id);
        $validated['user_id'] = $vehicle->user_id;

        Reminder::create($validated);
        return json_encode([
            'success'=>true,
            'message'=>"Reminder created successfully"
        ]);
    }
    public function edit($id)
    {
        $reminder = Reminder::findOrFail($id);
        $vehicles = Vehicle::all();
        return view('admin.reminders.edit', compact('reminder', 'vehicles'));
    }
    public function update(Request $request, Reminder $reminder)
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'type' => 'required|in:insurance,rc,custom,service',
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'reminder_date' => 'required|date',
            'status'=>'required|in:pending,sent,done'
        ]);

        $vehicle = Vehicle::select('id', 'user_id')
            ->findOrFail($validated['vehicle_id']);

        $validated['user_id'] = $vehicle->user_id;
        $reminder->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Reminder updated successfully'
        ]);
    }
    public function delete(Reminder $reminder) {
        Reminder::find($reminder->id)->delete();
        return json_encode([
            'success'=>true,
            'message'=>"Reminder deleted successfully"
        ]);
    }
}
