<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Maintenance extends Model
{
    //
     protected $fillable = [
        'vehicle_id',
        'type',
        'date',
        'notes'
    ];
    protected $casts = [
        'date'=>'date'
    ];
    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }
}
