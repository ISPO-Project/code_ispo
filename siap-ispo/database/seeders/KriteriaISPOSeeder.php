<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\KriteriaISPO;

class KriteriaISPOSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        KriteriaISPO::create([
            'nama_kriteria' => 'Legalitas Lahan',
            'indikator' => 'Memiliki sertifikat hak milik (SHM)',
            'prinsip' => 'Pendaftaran Lahan',
            'verifier' => 'Dokumen SHM/SHGB',
            'bobot' => 30.00,
        ]);

        KriteriaISPO::create([
            'nama_kriteria' => 'Pengelolaan Lingkungan',
            'indikator' => 'Tidak melakukan pembakaran lahan',
            'prinsip' => 'Lingkungan Hidup',
            'verifier' => 'Laporan pengelolaan limbah',
            'bobot' => 40.00,
        ]);

        KriteriaISPO::create([
            'nama_kriteria' => 'Praktik Budidaya',
            'indikator' => 'Menerapkan GAP (Good Agricultural Practice)',
            'prinsip' => 'Budidaya Berkelanjutan',
            'verifier' => 'Catatan pemupukan dan panen',
            'bobot' => 20.00,
        ]);

        KriteriaISPO::create([
            'nama_kriteria' => 'Tanggung Jawab Sosial',
            'indikator' => 'Memberikan pelatihan kepada pekerja',
            'prinsip' => 'Sosial dan Ketenagakerjaan',
            'verifier' => 'Dokumen pelatihan',
            'bobot' => 10.00,
        ]);

        echo "KriteriaISPOSeeder berhasil dijalankan!\n";
    }
}
