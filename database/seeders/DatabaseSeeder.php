<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Company;
use App\Models\Employee;
use App\Models\Task;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Admin User using DB for speed
        DB::table('users')->insert([
            'name' => 'admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin'),
            'is_admin' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 2. Create some regular users
        $users = User::factory(3)->create();

        // 3. Create Companies for these users
        foreach ($users as $user) {
            $companies = Company::factory(2)->create(['user_id' => $user->id]);
            
            foreach ($companies as $company) {
                // 4. Create Employees for each company
                $employees = Employee::factory(3)->create(['company_id' => $company->id]);
                
                // 5. Create Tasks and attach to employees
                foreach ($employees as $employee) {
                    $tasks = Task::factory(2)->create();
                    
                    // Use DB::table for many-to-many pivot insertion (faster)
                    foreach ($tasks as $task) {
                        DB::table('employee_task')->insert([
                            'employee_id' => $employee->id,
                            'task_id' => $task->id,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
            }
        }
    }
}
