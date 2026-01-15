<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Report;
use App\Models\ReportStatusLog;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ReportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get roles
        $roleMasyarakat = \App\Models\Role::where('name', 'Masyarakat')->first();
        $roleAdmin = \App\Models\Role::where('name', 'Admin Diskominfo')->first();
        $rolePetugas = \App\Models\Role::where('name', 'Petugas')->first();

        // Get users
        $masyarakatUsers = User::where('role_id', $roleMasyarakat->id)->get();
        $adminUsers = User::where('role_id', $roleAdmin->id)->get();
        $petugasUsers = User::where('role_id', $rolePetugas->id)->get();

        // Get categories
        $categories = Category::all();

        // Create demo reports
        $reports = [
            [
                'user_id' => $masyarakatUsers->first()->id,
                'category_id' => $categories->where('name', 'Infrastruktur')->first()->id,
                'title' => 'Jalan Rusak di Jl. Merdeka',
                'description' => 'Jalan di Jl. Merdeka terdapat banyak lubang yang mengganggu pengguna jalan. Perlu segera diperbaiki untuk keselamatan pengguna jalan.',
                'location' => 'Jl. Merdeka No. 123',
                'status' => 'verified',
                'assigned_to' => $petugasUsers->first()->id,
                'verified_by' => $adminUsers->first()->id,
                'verified_at' => now()->subDays(2),
            ],
            [
                'user_id' => $masyarakatUsers->skip(1)->first()->id,
                'category_id' => $categories->where('name', 'Kebersihan')->first()->id,
                'title' => 'Sampah Menumpuk di Pasar',
                'description' => 'Sampah di area pasar sudah menumpuk dan berbau tidak sedap. Perlu segera dibersihkan.',
                'location' => 'Pasar Induk',
                'status' => 'in_process',
                'assigned_to' => $petugasUsers->first()->id,
                'verified_by' => $adminUsers->first()->id,
                'verified_at' => now()->subDays(1),
                'action_notes' => 'Tim kebersihan sudah dikerahkan untuk membersihkan area pasar.',
            ],
            [
                'user_id' => $masyarakatUsers->first()->id,
                'category_id' => $categories->where('name', 'Kesehatan')->first()->id,
                'title' => 'Fasilitas Puskesmas Kurang Memadai',
                'description' => 'Fasilitas di Puskesmas perlu ditingkatkan untuk memberikan pelayanan yang lebih baik.',
                'location' => 'Puskesmas Kecamatan',
                'status' => 'completed',
                'assigned_to' => $petugasUsers->skip(1)->first()->id,
                'verified_by' => $adminUsers->first()->id,
                'verified_at' => now()->subDays(5),
                'action_notes' => 'Fasilitas sudah diperbarui dengan penambahan peralatan medis baru.',
                'completion_proof_image' => null,
            ],
            [
                'user_id' => $masyarakatUsers->skip(1)->first()->id,
                'category_id' => $categories->where('name', 'Pendidikan')->first()->id,
                'title' => 'Permintaan Perpustakaan Keliling',
                'description' => 'Masyarakat membutuhkan perpustakaan keliling untuk meningkatkan minat baca.',
                'location' => 'Kampung Sukajadi',
                'status' => 'submitted',
            ],
            [
                'user_id' => $masyarakatUsers->skip(2)->first()->id,
                'category_id' => $categories->where('name', 'Keamanan')->first()->id,
                'title' => 'Penerangan Jalan Kurang',
                'description' => 'Penerangan jalan di kawasan perumahan sangat kurang, mengakibatkan kurangnya keamanan warga.',
                'location' => 'Perumahan Griya Asri',
                'status' => 'submitted',
            ],
        ];

        foreach ($reports as $reportData) {
            $report = Report::create($reportData);

            // Create status log
            ReportStatusLog::create([
                'report_id' => $report->id,
                'status' => $report->status,
                'changed_by' => $report->verified_by ?? $report->user_id,
                'notes' => 'Status awal: ' . $report->status,
            ]);
        }
    }
}
