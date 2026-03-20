<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use \App\Traits\BelongsToUser;

class Worker extends Model
{
    use HasFactory;
    use BelongsToUser;

    protected $fillable = ['user_id', 'name', 'specialty', 'phone' , 'wage'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function laborLogs()
    {
        return $this->hasMany(LaborLog::class);
    }
}