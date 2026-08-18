<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    //
    protected $fillable = [
        'vehicle_id',
        'category_id',
        'start_service_date',
        'end_service_date',
        'description',
        'service_center',
        'cost',
        'created_by',
        'status'
    ];

    protected $casts = [
        'start_service_date' => 'date',
        'end_service_date' => 'date',
    ];

    public function category(){
        return $this->belongsTo(Category::class);
    }
    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
