<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class UserController extends Controller
{
    //
    public function index()
    {
        $users = User::with(['vehicles' => function ($q) {
            $q->whereHas('services');
        }])
            ->whereHas('vehicles.services')
            ->paginate(5);
        return view('admin.users.index', compact('users'));
    }
    public function create()
    {
        return view('admin.users.create');
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'phone' => 'required|string|max:20',
            'city' => 'required|string|max:100',
            'address' => 'required|string',
        ]);

        $user = User::create($validated);
        $allowedRoles = ['user', 'service_manager'];

        $role = in_array($request->role, $allowedRoles) ? $request->role : 'user';

        $user->assignRole($role);
        return redirect()->route('admin.users.index')
            ->with('success', 'User Added Successfully');
    }
    public function destroy($id){
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'user deleted successfully.');
    }
    public function edit(){
        dd('skdjsd');
    }
}
