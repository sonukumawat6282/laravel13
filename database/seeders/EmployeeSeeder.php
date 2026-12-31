<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Employee;
class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       for ($i=0; $i < 10000; $i++) { 
        Employee::create([
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
        ])->details()->create([
            'phone' => fake()->phoneNumber(),
            'salary' => fake()->randomFloat(2, 30000, 100000),
        ]);
       }
    }
}
