<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();

        if (!$admin) {
            // Admin tidak punya NIM dan prodi, cukup nama dan password
            $data['nama']     = 'Rakha Dimas Daniel';
            $data['role']     = 'admin';
            $data['password'] = Hash::make('admin12345');

            User::create($data);
        }
    }
}
