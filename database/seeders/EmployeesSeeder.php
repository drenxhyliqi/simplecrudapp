<?php

namespace Database\Seeders;

use App\Models\employees;
use Illuminate\Database\Seeder;
use App\Models\User;

class EmployeesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        employees::factory()->count(20)->create();
    }
}
