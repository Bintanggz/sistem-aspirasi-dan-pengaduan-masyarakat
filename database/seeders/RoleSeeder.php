<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Masyarakat',
                'description' => 'Pengguna umum yang dapat mengajukan aspirasi dan pengaduan',
            ],
            [
                'name' => 'Admin Diskominfo',
                'description' => 'Administrator yang mengelola sistem dan verifikasi laporan',
            ],
            [
                'name' => 'Petugas',
                'description' => 'Petugas yang menangani laporan yang ditugaskan',
            ],
            [
                'name' => 'Kepala',
                'description' => 'Kepala yang memiliki akses read-only untuk monitoring',
            ],
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }
    }
}
