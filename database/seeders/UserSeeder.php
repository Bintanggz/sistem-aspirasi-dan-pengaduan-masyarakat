<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get roles
        $roleMasyarakat = Role::where('name', 'Masyarakat')->first();
        $roleAdmin = Role::where('name', 'Admin Diskominfo')->first();
        $rolePetugas = Role::where('name', 'Petugas')->first();
        $roleKepala = Role::where('name', 'Kepala')->first();

        // Create Admin
        User::create([
            'name' => 'Admin Diskominfo',
            'email' => 'admin@diskominfo.go.id',
            'password' => Hash::make('password'),
            'role_id' => $roleAdmin->id,
        ]);

        // Create Petugas
        User::create([
            'name' => 'Petugas 1',
            'email' => 'petugas1@diskominfo.go.id',
            'password' => Hash::make('password'),
            'role_id' => $rolePetugas->id,
        ]);

        User::create([
            'name' => 'Petugas 2',
            'email' => 'petugas2@diskominfo.go.id',
            'password' => Hash::make('password'),
            'role_id' => $rolePetugas->id,
        ]);

        // Create Kepala
        User::create([
            'name' => 'Kepala Diskominfo',
            'email' => 'kepala@diskominfo.go.id',
            'password' => Hash::make('password'),
            'role_id' => $roleKepala->id,
        ]);

        // Create Masyarakat (demo users)
        User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => Hash::make('password'),
            'role_id' => $roleMasyarakat->id,
        ]);

        User::create([
            'name' => 'Siti Nurhaliza',
            'email' => 'siti@example.com',
            'password' => Hash::make('password'),
            'role_id' => $roleMasyarakat->id,
        ]);

        User::create([
            'name' => 'Ahmad Fauzi',
            'email' => 'ahmad@example.com',
            'password' => Hash::make('password'),
            'role_id' => $roleMasyarakat->id,
        ]);
    }
}
