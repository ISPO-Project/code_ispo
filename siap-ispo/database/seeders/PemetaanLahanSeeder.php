<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PemetaanLahan;
use App\Models\User;

class PemetaanLahanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil semua user dengan role pekebun
        $pekebuns = User::where('role', 'pekebun')->get();

        // Data pemetaan lahan dengan lokasi Rohil
        $pemetaanData = [
            // Data dengan user_id (milik pekebun) - Kebun Sawit
            [
                'id_lahan' => 'KB001',
                'user_id' => $pekebuns->where('email', 'pekebun@ispo.com')->first()->id ?? null,
                'deskripsi' => 'Kebun Sawit',
                'desa' => 'Labuhan Tangga Baru',
                'kecamatan' => 'Bangko',
                'status_ispo' => 'Lulus',
                'tingkat_kesiapan' => 'Siap',
                'luas_lahan' => 120.5,
                'geometry_type' => 'polygon',
                'geometry' => json_encode([
                    "type" => "Polygon",
                    "coordinates" => [[
                        [100.78, 2.03],
                        [100.82, 2.03],
                        [100.82, 2.07],
                        [100.78, 2.07],
                        [100.78, 2.03]
                    ]]
                ])
            ],
            [
                'id_lahan' => 'KB002',
                'user_id' => $pekebuns->where('email', 'heri@ispo.com')->first()->id ?? null,
                'deskripsi' => 'Kebun Sawit',
                'desa' => 'Labuhan Tangga Baru',
                'kecamatan' => 'Bangko',
                'status_ispo' => 'Dalam Proses',
                'tingkat_kesiapan' => 'Dalam Evaluasi',
                'luas_lahan' => 85.2,
                'geometry_type' => 'polygon',
                'geometry' => json_encode([
                    "type" => "Polygon",
                    "coordinates" => [[
                        [100.83, 2.04],
                        [100.85, 2.04],
                        [100.85, 2.06],
                        [100.83, 2.06],
                        [100.83, 2.04]
                    ]]
                ])
            ],
            [
                'id_lahan' => 'KB003',
                'user_id' => $pekebuns->where('email', 'salwa@ispo.com')->first()->id ?? null,
                'deskripsi' => 'Kebun Sawit',
                'desa' => 'Sungai Rangau',
                'kecamatan' => 'Bangko',
                'status_ispo' => 'Perlu Perbaikan',
                'tingkat_kesiapan' => 'Belum Siap',
                'luas_lahan' => 150.8,
                'geometry_type' => 'polygon',
                'geometry' => json_encode([
                    "type" => "Polygon",
                    "coordinates" => [[
                        [100.75, 2.08],
                        [100.77, 2.08],
                        [100.77, 2.10],
                        [100.75, 2.10],
                        [100.75, 2.08]
                    ]]
                ])
            ],
            [
                'id_lahan' => 'KB004',
                'user_id' => $pekebuns->where('email', 'ahmad@ispo.com')->first()->id ?? null,
                'deskripsi' => 'Kebun Sawit',
                'desa' => 'Sungai Rangau',
                'kecamatan' => 'Bangko',
                'status_ispo' => 'Lulus',
                'tingkat_kesiapan' => 'Siap',
                'luas_lahan' => 95.7,
                'geometry_type' => 'polygon',
                'geometry' => json_encode([
                    "type" => "Polygon",
                    "coordinates" => [[
                        [100.79, 2.01],
                        [100.81, 2.01],
                        [100.81, 2.03],
                        [100.79, 2.03],
                        [100.79, 2.01]
                    ]]
                ])
            ],

            // Data TANPA user_id (milik admin/dummy data) - Kebun Sawit
            [
                'id_lahan' => 'KB005',
                'user_id' => null,
                'deskripsi' => 'Kebun Sawit',
                'desa' => 'Labuhan Tangga Baru',
                'kecamatan' => 'Bangko',
                'status_ispo' => 'Lulus',
                'tingkat_kesiapan' => 'Siap',
                'luas_lahan' => 200.3,
                'geometry_type' => 'polygon',
                'geometry' => json_encode([
                    "type" => "Polygon",
                    "coordinates" => [[
                        [100.86, 2.02],
                        [100.88, 2.02],
                        [100.88, 2.04],
                        [100.86, 2.04],
                        [100.86, 2.02]
                    ]]
                ])
            ],
            [
                'id_lahan' => 'KB006',
                'user_id' => null,
                'deskripsi' => 'Kebun Sawit',
                'desa' => 'Sungai Rangau',
                'kecamatan' => 'Bangko',
                'status_ispo' => 'Dalam Proses',
                'tingkat_kesiapan' => 'Dalam Evaluasi',
                'luas_lahan' => 175.9,
                'geometry_type' => 'polygon',
                'geometry' => json_encode([
                    "type" => "Polygon",
                    "coordinates" => [[
                        [100.73, 2.05],
                        [100.75, 2.05],
                        [100.75, 2.07],
                        [100.73, 2.07],
                        [100.73, 2.05]
                    ]]
                ])
            ],

            // Titik Kumpul
            [
                'id_lahan' => 'TK001',
                'user_id' => null,
                'deskripsi' => 'Titik Kumpul',
                'desa' => 'Labuhan Tangga Baru',
                'kecamatan' => 'Bangko',
                'status_ispo' => 'Lulus',
                'tingkat_kesiapan' => 'Siap',
                'luas_lahan' => 2.5,
                'geometry_type' => 'point',
                'geometry' => json_encode([
                    "type" => "Point",
                    "coordinates" => [100.80, 2.05]
                ])
            ],
            [
                'id_lahan' => 'TK002',
                'user_id' => $pekebuns->where('email', 'pekebun@ispo.com')->first()->id ?? null,
                'deskripsi' => 'Titik Kumpul',
                'desa' => 'Sungai Rangau',
                'kecamatan' => 'Bangko',
                'status_ispo' => 'Dalam Proses',
                'tingkat_kesiapan' => 'Dalam Evaluasi',
                'luas_lahan' => 1.8,
                'geometry_type' => 'point',
                'geometry' => json_encode([
                    "type" => "Point",
                    "coordinates" => [100.84, 2.07]
                ])
            ],

            // Akses Jalan
            [
                'id_lahan' => 'AJ001',
                'user_id' => null,
                'deskripsi' => 'Akses Jalan',
                'desa' => 'Labuhan Tangga Baru',
                'kecamatan' => 'Bangko',
                'status_ispo' => 'Lulus',
                'tingkat_kesiapan' => 'Siap',
                'luas_lahan' => 0.0,
                'geometry_type' => 'polyline',
                'geometry' => json_encode([
                    "type" => "LineString",
                    "coordinates" => [
                        [100.76, 2.04],
                        [100.82, 2.04],
                        [100.82, 2.08]
                    ]
                ])
            ],
            [
                'id_lahan' => 'AJ002',
                'user_id' => $pekebuns->where('email', 'budi@ispo.com')->first()->id ?? null,
                'deskripsi' => 'Akses Jalan',
                'desa' => 'Sungai Rangau',
                'kecamatan' => 'Bangko',
                'status_ispo' => 'Lulus',
                'tingkat_kesiapan' => 'Siap',
                'luas_lahan' => 0.0,
                'geometry_type' => 'polyline',
                'geometry' => json_encode([
                    "type" => "LineString",
                    "coordinates" => [
                        [100.78, 2.06],
                        [100.84, 2.06]
                    ]
                ])
            ],

            // Pabrik Pengolahan
            [
                'id_lahan' => 'PP001',
                'user_id' => null,
                'deskripsi' => 'Pabrik Pengolahan',
                'desa' => 'Labuhan Tangga Baru',
                'kecamatan' => 'Bangko',
                'status_ispo' => 'Lulus',
                'tingkat_kesiapan' => 'Siap',
                'luas_lahan' => 15.2,
                'geometry_type' => 'point',
                'geometry' => json_encode([
                    "type" => "Point",
                    "coordinates" => [100.81, 2.03]
                ])
            ],
            [
                'id_lahan' => 'PP002',
                'user_id' => $pekebuns->where('email', 'siti@ispo.com')->first()->id ?? null,
                'deskripsi' => 'Pabrik Pengolahan',
                'desa' => 'Sungai Rangau',
                'kecamatan' => 'Bangko',
                'status_ispo' => 'Dalam Proses',
                'tingkat_kesiapan' => 'Dalam Evaluasi',
                'luas_lahan' => 12.8,
                'geometry_type' => 'point',
                'geometry' => json_encode([
                    "type" => "Point",
                    "coordinates" => [100.77, 2.09]
                ])
            ]
        ];

        // Insert data ke database
        foreach ($pemetaanData as $data) {
            PemetaanLahan::create($data);
        }

        echo "PemetaanLahanSeeder berhasil dijalankan!\n";
        echo "Lokasi: Rokan Hilir (Rohil) - Kecamatan Bangko\n";
        echo "Desa: Labuhan Tangga Baru, Sungai Rangau\n";
        echo "Total data: " . count($pemetaanData) . "\n";
        echo "- Kebun Sawit: 6 data\n";
        echo "- Titik Kumpul: 2 data\n";
        echo "- Akses Jalan: 2 data\n";
        echo "- Pabrik Pengolahan: 2 data\n";
        echo "- Dengan user_id: 7 data\n";
        echo "- Tanpa user_id: 5 data\n";
    }
}
