<?php

namespace App\Models;

use Database\Factories\EmployeesFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class employees extends Model
{
    /** @use HasFactory<EmployeesFactory> */
    use HasFactory;
}
