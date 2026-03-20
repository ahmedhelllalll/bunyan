<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToUser;

class LaborLog extends Model
{
    use HasFactory;
    use BelongsToUser;

    protected $fillable = [
        'user_id', 
        'project_id', 
        'worker_id', 
        'log_date', 
        'wage', 
        'description'
    ];

    protected $casts = [
        'log_date' => 'date',
    ];

    public function user() 
    { 
        return $this->belongsTo(User::class); 
    }

    public function worker() 
    { 
        return $this->belongsTo(Worker::class); 
    }

    public function project() 
    { 
        return $this->belongsTo(Project::class); 
    }
}