<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HousekeeperSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();

        $housekeepers = [
            [
                'name' => 'Siti Aminah',
                'task' => 'Kebersihan Kamar',
                'assigned_area' => 'Lantai 1 (Kamar 101–110)',
                'shift' => 'Shift Pagi',
                'phone' => '081234567801',
                'status' => 'Aktif',
                'joined_date' => '2025-01-15',
                'notes' => 'Fokus pembersihan kamar dan ganti sprei mingguan.',
            ],
            [
                'name' => 'Budi Santoso',
                'task' => 'Area Umum & Lorong',
                'assigned_area' => 'Lobi, Koridor & Tangga',
                'shift' => 'Shift Pagi',
                'phone' => '081234567802',
                'status' => 'Aktif',
                'joined_date' => '2025-03-10',
                'notes' => 'Bertugas mengepel koridor setiap pagi dan sore.',
            ],
            [
                'name' => 'Dewi Lestari',
                'task' => 'Kamar Mandi & Sanitasi',
                'assigned_area' => 'Lantai 2 (Kamar Mandi Umum)',
                'shift' => 'Shift Siang',
                'phone' => '081234567803',
                'status' => 'Aktif',
                'joined_date' => '2025-06-01',
                'notes' => 'Pembersihan sanitasi dan pengisian ulang perlengkapan mandi.',
            ],
        ];

        foreach ($housekeepers as $item) {
            DB::table('housekeepers')->updateOrInsert(
                ['phone' => $item['phone']],
                array_merge($item, [
                    'created_at' => $now,
                    'updated_at' => $now,
                ])
            );
        }
    }
}