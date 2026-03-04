<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipment extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'model', 'serial_number', 'category', 'price', 'status', 'assigned_to', 'description'];

    public function assignedTo()
    {
        return $this->belongsTo(Employee::class, 'assigned_to');
    }

    public function requests()
    {
        return $this->hasMany(EquipmentRequest::class);
    }
}
