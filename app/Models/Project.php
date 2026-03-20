<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToUser;

class Project extends Model
{
    use HasFactory, BelongsToUser;

    protected $fillable = [
        'user_id', 
        'customer_id', 
        'name', 
        'location', 
        'status', 
        'total_contract_value', 
        'down_payment',
        'contract_description',
        'start_date'
    ];

    public function user() { return $this->belongsTo(User::class); }
    public function customer() { return $this->belongsTo(Customer::class); }
    public function laborLogs() { return $this->hasMany(LaborLog::class); }
    public function payments() { return $this->hasMany(Payment::class); }
}