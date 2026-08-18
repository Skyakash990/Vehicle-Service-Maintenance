<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\VehicleController as AdminVehicleController;
use App\Http\Controllers\Admin\ExpenseController as AdminExpenseController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\Admin\ReminderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\User\VehicleController;
use App\Http\Controllers\User\UserServiceController;
use App\Http\Middleware\validUser;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MailController;

Route::get('/', function () {
    return view('welcome'); // landing page
})->name('home');
Route::get('send-mail', [MailController::class, 'index']);
// Dashboard
Route::get('/dashboard', function () {
    return view('layouts.user.main');
})->middleware(['auth', 'verified'])->name('dashboard')->middleware(validUser::class);

// user only has vehicles and services related to their vehicles and reminders for services.

// ================= USER ROUTES ================= 
Route::middleware(['auth', 'role:user', 'is_admin'])
    ->prefix('user')
    ->name('user.')
    ->group(function () {
        Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
        Route::get('vehicles', [VehicleController::class, 'index'])->name('vehicles.index');
        Route::get('vehicles/create', [VehicleController::class, 'create'])->name('vehicles.create');
        Route::post('vehicles', [VehicleController::class, 'store'])->name('vehicles.store');
        Route::get('vehicles/{vehicle}/edit', [VehicleController::class, 'edit'])->name('vehicles.edit');
        Route::put('vehicles/{vehicle}', [VehicleController::class, 'update'])->name('vehicles.update');
        Route::get('/vehicles/{id}/edit-data', [VehicleController::class, 'editData']);
        Route::delete('vehicles/{vehicle}', [VehicleController::class, 'destroy'])->name('vehicles.destroy');
    });

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

//==================== ADMIN ROUTES =================
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/profile', [DashboardController::class, 'profile'])
            ->name('profile');

        Route::put('/profile/{id}', [DashboardController::class, 'updateProfile'])
            ->name('profile.update');

        Route::put('/profile/{id}/password', [DashboardController::class, 'updatePassword'])
            ->name('profile.password');

        // Vehicles Routes
        Route::get('/vehicles', [AdminVehicleController::class, 'index'])
            ->name('vehicles.index');

        Route::get('/vehicles/create', [AdminVehicleController::class, 'create'])
            ->name('vehicles.create');

        Route::post('/vehicles', [AdminVehicleController::class, 'store'])
            ->name('vehicles.store');

        Route::get('/vehicles/{vehicle}/edit', [AdminVehicleController::class, 'edit'])
            ->name('vehicles.edit');

        Route::put('/vehicles/{vehicle}', [AdminVehicleController::class, 'update'])
            ->name('vehicles.update');

        Route::delete('/vehicles/{id}', [AdminVehicleController::class, 'destroy'])
            ->name('vehicles.destroy');

        Route::delete('/vehicles/data/massdelete', [AdminVehicleController::class, 'massDelete'])
            ->name('vehicles.massdelete');

        // Extra route (data)
        Route::get('/vehicles/data', [AdminVehicleController::class, 'data'])
            ->name('vehicles.data');

        //Users routes
        Route::get('/users', [AdminUserController::class, 'index'])
            ->name('users.index');

        Route::get('/users/create', [AdminUserController::class, 'create'])
            ->name('users.create');

        Route::post('/users', [AdminUserController::class, 'store'])
            ->name('users.store');

        Route::delete('/users/{id}', [AdminUserController::class, 'destroy'])
            ->name('users.delete');

        Route::get('/users/{id}',[AdminUserController::class,'edit'])
            ->name('users.edit');

        //vehicle info route
        Route::get('/vehicles/{id}/info', [AdminVehicleController::class, 'info'])
            ->name('vehicles.vehicleinfo');

        //pdf route
        Route::get('/vehicles/{vehicle}/pdf', [AdminVehicleController::class, 'downloadPdf'])
            ->name('vehicles.pdf');

        //Excel route
        Route::get('/vehicles/{vehicle}/excel/download', [AdminVehicleController::class, 'downloadExcel'])
            ->name('vehicles.excel');

        Route::get('/vehicles/excel/export', [AdminVehicleController::class, 'vehicleExcel'])
            ->name('vehicles.vehicleExcel');

        Route::get('/vehicles/pdf/export', [AdminVehicleController::class, 'vehiclePdf'])
            ->name('vehicles.vehiclePdf');

        // Services Routes
        Route::get('/services', [AdminServiceController::class, 'index'])
            ->name('services.index');

        Route::get('/services/create', [AdminServiceController::class, 'create'])
            ->name('services.create');

        Route::post('/services', [AdminServiceController::class, 'store'])
            ->name('services.store');

        Route::get('/services/{service}', [AdminServiceController::class, 'show'])
            ->name('services.show');

        Route::get('/services/{service}/edit', [AdminServiceController::class, 'edit'])
            ->name('services.edit');

        Route::put('/services/{service}', [AdminServiceController::class, 'update'])
            ->name('services.update');

        Route::delete('/services/{service}', [AdminServiceController::class, 'destroy'])
            ->name('services.destroy');

        //Expense Routes

        Route::get('/expenses', [AdminExpenseController::class, 'index'])
            ->name('expenses.index');

        Route::get('/expenses/create', [AdminExpenseController::class, 'create'])
            ->name('expenses.create');

        Route::post('/expenses', [AdminExpenseController::class, 'store'])
            ->name('expenses.store');

        Route::put('/expenses/{id}', [AdminExpenseController::class, 'update'])
            ->name('expenses.update');

        Route::delete('/expenses/{id}', [AdminExpenseController::class, 'destroy'])
            ->name('expenses.destroy');

        Route::get('/expenses/{id}/edit', [AdminExpenseController::class, 'edit'])
            ->name('expenses.edit');

        //Reminders Routes
        Route::get('/reminders', [ReminderController::class, 'index'])
            ->name('reminders.index');

        Route::get('/reminders/create', [ReminderController::class, 'create'])
            ->name('reminders.create');

        Route::post('/reminders', [ReminderController::class, 'store'])
            ->name('reminders.store');

        Route::get('/reminders/{reminder}/edit', [ReminderController::class, 'edit'])
            ->name('reminders.edit');

        Route::put('/reminders/{reminder}', [ReminderController::class, 'update'])
            ->name('reminders.update');

        Route::delete('/reminders/{reminder}', [ReminderController::class, 'delete'])
            ->name('reminders.delete');
    });

require __DIR__ . '/auth.php';
