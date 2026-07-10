<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        collect([
          [
            'name' => 'Admin LCL',
            'email' => 'admin@lcl.com',
            'address' => fake()->address(),
            'password' => 'password',
            'role' => 'admin',
          ],
          [
            'name' => 'Supervisor Logistik',
            'email' => 'supervisor@lcl.com',
            'address' => fake()->address(),
            'password' => 'password',
            'role' => 'supervisor',
          ],
          [
            'name' => 'Gudang Satu',
            'email' => 'warehouse@lcl.com',
            'address' => fake()->address(),
            'password' => 'password',
            'role' => 'warehouse',
          ],
        ])->each(fn($q) => User::create($q));
    }
}
