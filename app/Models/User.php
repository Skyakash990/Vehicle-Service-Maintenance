<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

#[Fillable(['name', 'email', 'password','phone','address','city'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    public function vehicles()
    {
        return $this->hasMany(Vehicle::class, 'user_id');
    }
    public function remainders()
    {
        return $this->hasMany(Reminder::class, 'user_id');
    }
    public function services()
    {
        return $this->hasManyThrough(
            Service::class,
            Vehicle::class,
            'user_id',     // vehicles.user_id
            'vehicle_id',  // services.vehicle_id
            'id',          // users.id
            'id'           // vehicles.id
        );
    }
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
