<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'email', 'phone', 'department', 'position', 'role_id'];

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function equipment()
    {
        return $this->hasMany(Equipment::class, 'assigned_to');
    }

    public function requests()
    {
        return $this->hasMany(EquipmentRequest::class);
    }
}
