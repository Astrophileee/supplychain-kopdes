<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RolesAndUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Membuat role
        $roleAdmin = Role::firstOrCreate(['name' => 'admin']);
        $roleKetua = Role::firstOrCreate(['name' => 'ketua_koperasi']);

        // Membuat user admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@koperasi.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password123'),
            ]
        );
        $admin->assignRole($roleAdmin);

        // Membuat user ketua koperasi
        $ketua = User::firstOrCreate(
            ['email' => 'ketua@koperasi.com'],
            [
                'name' => 'Ketua Koperasi',
                'password' => Hash::make('password123'),
            ]
        );
        $ketua->assignRole($roleKetua);
    }
}
