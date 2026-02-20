<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    /** @use HasFactory<\Database\Factories\EmployeeFactory> */
    use HasFactory;

    protected $fillable = ['first_name', 'last_name', 'position', 'department', 'hire_date', 'status'];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
