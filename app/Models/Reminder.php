<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reminder extends Model
{
    protected $fillable = [
        'user_id',
        'vehicle_id',
        'type',
        'message',
        'reminder_date',
        'is_sent',
        'title',
        'status'
    ];

    protected $casts = [
        'reminder_date' => 'date',
        'is_sent' => 'boolean'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }
}
