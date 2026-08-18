<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    protected $fillable = [
        'vehicle_id',
        'category_id',
        'amount',
        'date',
        'description'
        
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'date' => 'date'
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
