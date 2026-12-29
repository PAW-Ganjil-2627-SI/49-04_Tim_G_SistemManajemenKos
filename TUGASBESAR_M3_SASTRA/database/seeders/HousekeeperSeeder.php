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
                'shift' => 'Pagi',
                'phone' => '081234567801',
                'status' => 'Aktif',
                'joined_date' => '2025-01-15',
                'notes' => 'Fokus pembersihan kamar dan ganti sprei mingguan.',
            ],
            [
                'name' => 'Budi Santoso',
                'task' => 'Kebersihan Area Umum',
                'assigned_area' => 'Lobi, Koridor & Tangga',
                'shift' => 'Pagi',
                'phone' => '081234567802',
                'status' => 'Aktif',
                'joined_date' => '2025-03-10',
                'notes' => 'Bertugas mengepel koridor setiap pagi dan sore.',
            ],
            [
                'name' => 'Dewi Lestari',
                'task' => 'Laundry & Linen',
                'assigned_area' => 'Ruang Laundry Lantai 1',
                'shift' => 'Siang',
                'phone' => '081234567803',
                'status' => 'Aktif',
                'joined_date' => '2025-06-01',
                'notes' => 'Menangani cucian sprei, sarung bantal, dan gorden.',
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