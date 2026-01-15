<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Infrastruktur',
                'description' => 'Keluhan dan aspirasi terkait infrastruktur jalan, jembatan, fasilitas umum',
            ],
            [
                'name' => 'Kesehatan',
                'description' => 'Keluhan dan aspirasi terkait pelayanan kesehatan masyarakat',
            ],
            [
                'name' => 'Pendidikan',
                'description' => 'Keluhan dan aspirasi terkait pelayanan pendidikan',
            ],
            [
                'name' => 'Kebersihan',
                'description' => 'Keluhan dan aspirasi terkait kebersihan lingkungan',
            ],
            [
                'name' => 'Keamanan',
                'description' => 'Keluhan dan aspirasi terkait keamanan dan ketertiban',
            ],
            [
                'name' => 'Pelayanan Publik',
                'description' => 'Keluhan dan aspirasi terkait pelayanan publik',
            ],
            [
                'name' => 'Lainnya',
                'description' => 'Keluhan dan aspirasi lainnya',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
