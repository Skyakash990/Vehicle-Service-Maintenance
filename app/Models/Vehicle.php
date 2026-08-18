<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;
    //
    protected $fillable = [
        'user_id',
        'vehicle_type',
        'owner_name',
        'brand',
        'model',
        'vehicle_purchase_date',
        'rc_proof',
        'rc_issue_date',
        'rc_expiry_date',
        'registration_number',
        'vehicle_identification_number',
        'engine_number',
        'chassis_number',
        'fuel_type',
        'transmission',
        'engine_capacity',
        'mileage',
        'notes',
        'is_active',
        'odometer_reading'
    ];
    protected $casts = [
        'vehicle_purchase_date'=>'date',
        'rc_issue_date' => 'date',
        'rc_expiry_date'=>'date'
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function services()
    {
        return $this->hasMany(Service::class);
    }
    public function maintenances()
    {
        return $this->hasMany(Maintenance::class);
    }
    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }
}
