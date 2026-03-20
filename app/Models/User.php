<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function customers() { return $this->hasMany(Customer::class); }
    public function projects() { return $this->hasMany(Project::class); }
    public function workers() { return $this->hasMany(Worker::class); }
    public function laborLogs() { return $this->hasMany(LaborLog::class); }

    public function isContractor(): bool
    {
        return $this->role === 'contractor';
    }
}