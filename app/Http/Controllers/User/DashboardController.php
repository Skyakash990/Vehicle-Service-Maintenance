<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\Reminder;
use App\Models\Service;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    //
    public function index()
    {
        $userId = Auth::id();
        $vehicles = Vehicle::where('user_id', $userId)->get();
        $totalVehicles = $vehicles->count();

        $totalServices = Service::whereHas('vehicle', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })->count();

        $totalExpenses = Expense::whereHas('vehicle', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })->sum('amount');


        $pendingReminders = Reminder::where('user_id', $userId)
            ->where('status', 'sent')
            ->get();

        $user = auth()->user();

        $totalServices = $user->services()->count();

        $totalExpense = $user->services()->sum('cost');

        $services = $user->services()
            ->latest('start_service_date')
            ->get();

        $expenseBreakdown = $user
            ->services()
            ->selectRaw('vehicle_id, SUM(cost) as total')
            ->groupBy('vehicle_id')
            ->with('vehicle') // to get vehicle details
            ->get();

        return view('user.dashboard', compact(
            'vehicles',
            'totalVehicles',
            'totalServices',
            'totalExpenses',
            'pendingReminders',
            'services',
            'totalExpense',
            'expenseBreakdown',
        ));
    }
}
