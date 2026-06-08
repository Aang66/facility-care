<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    /**
     * Seed all school locations from the school map.
     */
    public function run(): void
    {
        $locations = [
            // ═══════════════════════════════════════════
            // LANTAI 1 (Biru di peta)
            // ═══════════════════════════════════════════

            // -- Gedung Utama / Administrasi --
            ['name' => 'R. TU', 'type' => 'room', 'floor' => 'lantai_1', 'building' => 'Gedung Utama'],
            ['name' => 'KS (Kepala Sekolah)', 'type' => 'room', 'floor' => 'lantai_1', 'building' => 'Gedung Utama'],
            ['name' => 'Ruang Tamu', 'type' => 'room', 'floor' => 'lantai_1', 'building' => 'Gedung Utama'],
            ['name' => 'Teras', 'type' => 'area', 'floor' => 'lantai_1', 'building' => 'Gedung Utama'],
            ['name' => 'Ruang Guru', 'type' => 'room', 'floor' => 'lantai_1', 'building' => 'Gedung Utama'],
            ['name' => 'Gudang (Utama)', 'type' => 'room', 'floor' => 'lantai_1', 'building' => 'Gedung Utama'],
            ['name' => 'Pos Satpam', 'type' => 'room', 'floor' => 'lantai_1', 'building' => 'Gedung Utama'],

            // -- Ruang Kantor / BK --
            ['name' => 'PSG', 'type' => 'room', 'floor' => 'lantai_1', 'building' => 'Gedung Tengah'],
            ['name' => 'R. BP/BK 1', 'type' => 'room', 'floor' => 'lantai_1', 'building' => 'Gedung Tengah'],
            ['name' => 'R. BP/BK 2', 'type' => 'room', 'floor' => 'lantai_1', 'building' => 'Gedung Tengah'],
            ['name' => 'R. Arsip', 'type' => 'room', 'floor' => 'lantai_1', 'building' => 'Gedung Tengah'],
            ['name' => 'R. Waka', 'type' => 'room', 'floor' => 'lantai_1', 'building' => 'Gedung Tengah'],

            // -- Ruang Kelas Lantai 1 --
            ['name' => 'R. 06', 'type' => 'room', 'floor' => 'lantai_1', 'building' => 'Blok Selatan'],
            ['name' => 'R. 07', 'type' => 'room', 'floor' => 'lantai_1', 'building' => 'Blok Selatan'],
            ['name' => 'R. 08', 'type' => 'room', 'floor' => 'lantai_1', 'building' => 'Blok Selatan'],
            ['name' => 'R. 09', 'type' => 'room', 'floor' => 'lantai_1', 'building' => 'Blok Selatan'],
            ['name' => 'R. 10', 'type' => 'room', 'floor' => 'lantai_1', 'building' => 'Blok Selatan'],

            // -- Area Luar --
            ['name' => 'Mushola', 'type' => 'area', 'floor' => 'lantai_1', 'building' => 'Area Luar'],
            ['name' => 'Parkir Siswa', 'type' => 'area', 'floor' => 'lantai_1', 'building' => 'Area Luar'],

            // -- Bengkel Area --
            ['name' => 'Bengkel Kerja Bangku', 'type' => 'room', 'floor' => 'lantai_1', 'building' => 'Bengkel'],
            ['name' => 'Bengkel Teknik Pengelasan', 'type' => 'room', 'floor' => 'lantai_1', 'building' => 'Bengkel'],
            ['name' => 'Bengkel Teknik Pemesinan', 'type' => 'room', 'floor' => 'lantai_1', 'building' => 'Bengkel'],
            ['name' => 'Beng. Bubut / Frais', 'type' => 'room', 'floor' => 'lantai_1', 'building' => 'Bengkel'],
            ['name' => 'Bengkel CNC', 'type' => 'room', 'floor' => 'lantai_1', 'building' => 'Bengkel'],
            ['name' => 'Bengkel 1', 'type' => 'room', 'floor' => 'lantai_1', 'building' => 'Bengkel'],

            // -- Bengkel TKR --
            ['name' => 'Bengkel TKR', 'type' => 'room', 'floor' => 'lantai_1', 'building' => 'Blok Utara'],
            ['name' => 'B. TKR 1', 'type' => 'room', 'floor' => 'lantai_1', 'building' => 'Blok Utara'],
            ['name' => 'B. TKR 2', 'type' => 'room', 'floor' => 'lantai_1', 'building' => 'Blok Utara'],
            ['name' => 'B. TKR 3', 'type' => 'room', 'floor' => 'lantai_1', 'building' => 'Blok Utara'],
            ['name' => 'B. TKR 4', 'type' => 'room', 'floor' => 'lantai_1', 'building' => 'Blok Utara'],
            ['name' => 'B. TKR 5', 'type' => 'room', 'floor' => 'lantai_1', 'building' => 'Blok Utara'],

            // -- Ruang Khusus Lantai 1 --
            ['name' => 'R. 25', 'type' => 'room', 'floor' => 'lantai_1', 'building' => 'Blok Utara'],
            ['name' => 'R. 26', 'type' => 'room', 'floor' => 'lantai_1', 'building' => 'Blok Utara'],
            ['name' => 'R. Osis', 'type' => 'room', 'floor' => 'lantai_1', 'building' => 'Blok Utara'],
            ['name' => 'Perpustakaan', 'type' => 'room', 'floor' => 'lantai_1', 'building' => 'Blok Utara'],

            // -- Ruang Kelas Lantai 1 (Blok Timur) --
            ['name' => 'R. 22', 'type' => 'room', 'floor' => 'lantai_1', 'building' => 'Gedung Timur'],
            ['name' => 'R. 23', 'type' => 'room', 'floor' => 'lantai_1', 'building' => 'Gedung Timur'],
            ['name' => 'R. 24', 'type' => 'room', 'floor' => 'lantai_1', 'building' => 'Gedung Timur'],

            // -- WC --
            ['name' => 'WC 1', 'type' => 'area', 'floor' => 'lantai_1', 'building' => 'Gedung Timur'],
            ['name' => 'WC 2', 'type' => 'area', 'floor' => 'lantai_1', 'building' => 'Gedung Timur'],

            // ═══════════════════════════════════════════
            // LANTAI 2 (Hijau di peta)
            // ═══════════════════════════════════════════

            // -- Ruang TJP (Lantai 2) --
            ['name' => 'TJP 1', 'type' => 'room', 'floor' => 'lantai_2', 'building' => 'Gedung Tengah'],
            ['name' => 'TJP 2', 'type' => 'room', 'floor' => 'lantai_2', 'building' => 'Gedung Tengah'],
            ['name' => 'TJP 3', 'type' => 'room', 'floor' => 'lantai_2', 'building' => 'Gedung Tengah'],
            ['name' => 'TJP 4', 'type' => 'room', 'floor' => 'lantai_2', 'building' => 'Gedung Tengah'],
            ['name' => 'TJP 5', 'type' => 'room', 'floor' => 'lantai_2', 'building' => 'Gedung Timur'],
            ['name' => 'TJP 6', 'type' => 'room', 'floor' => 'lantai_2', 'building' => 'Gedung Timur'],
            ['name' => 'TJP 7', 'type' => 'room', 'floor' => 'lantai_2', 'building' => 'Gedung Timur'],

            // -- Ruang Kelas Lantai 2 --
            ['name' => 'R. 01', 'type' => 'room', 'floor' => 'lantai_2', 'building' => 'Bengkel'],
            ['name' => 'R. 02', 'type' => 'room', 'floor' => 'lantai_2', 'building' => 'Bengkel'],
            ['name' => 'R. 03', 'type' => 'room', 'floor' => 'lantai_2', 'building' => 'Bengkel'],
            ['name' => 'R. 04', 'type' => 'room', 'floor' => 'lantai_2', 'building' => 'Bengkel'],
            ['name' => 'R. 05', 'type' => 'room', 'floor' => 'lantai_2', 'building' => 'Bengkel'],
            ['name' => 'R. 11', 'type' => 'room', 'floor' => 'lantai_2', 'building' => 'Blok Selatan'],
            ['name' => 'R. 12', 'type' => 'room', 'floor' => 'lantai_2', 'building' => 'Blok Selatan'],
            ['name' => 'R. 13', 'type' => 'room', 'floor' => 'lantai_2', 'building' => 'Blok Selatan'],
            ['name' => 'R. 14', 'type' => 'room', 'floor' => 'lantai_2', 'building' => 'Blok Selatan'],
            ['name' => 'R. 15', 'type' => 'room', 'floor' => 'lantai_2', 'building' => 'Blok Selatan'],
            ['name' => 'R. 16', 'type' => 'room', 'floor' => 'lantai_2', 'building' => 'Blok Selatan'],
            ['name' => 'R. 17', 'type' => 'room', 'floor' => 'lantai_2', 'building' => 'Bengkel'],
            ['name' => 'R. 18', 'type' => 'room', 'floor' => 'lantai_2', 'building' => 'Bengkel'],
            ['name' => 'R. 19', 'type' => 'room', 'floor' => 'lantai_2', 'building' => 'Bengkel'],

            // -- R. 28-42 Lantai 2 (Blok Utara) --
            ['name' => 'R. 28', 'type' => 'room', 'floor' => 'lantai_2', 'building' => 'Blok Utara'],
            ['name' => 'R. 29', 'type' => 'room', 'floor' => 'lantai_2', 'building' => 'Blok Utara'],
            ['name' => 'R. 30', 'type' => 'room', 'floor' => 'lantai_2', 'building' => 'Blok Utara'],
            ['name' => 'R. 31', 'type' => 'room', 'floor' => 'lantai_2', 'building' => 'Blok Utara'],
            ['name' => 'R. 32', 'type' => 'room', 'floor' => 'lantai_2', 'building' => 'Blok Utara'],
            ['name' => 'R. 33', 'type' => 'room', 'floor' => 'lantai_2', 'building' => 'Blok Utara'],
            ['name' => 'R. 34', 'type' => 'room', 'floor' => 'lantai_2', 'building' => 'Blok Utara'],
            ['name' => 'R. 35', 'type' => 'room', 'floor' => 'lantai_2', 'building' => 'Blok Utara'],
            ['name' => 'R. 36', 'type' => 'room', 'floor' => 'lantai_2', 'building' => 'Blok Utara'],
            ['name' => 'R. 37', 'type' => 'room', 'floor' => 'lantai_2', 'building' => 'Blok Utara'],
            ['name' => 'R. 38', 'type' => 'room', 'floor' => 'lantai_2', 'building' => 'Blok Utara'],
            ['name' => 'R. 39', 'type' => 'room', 'floor' => 'lantai_2', 'building' => 'Blok Utara'],
            ['name' => 'R. 40', 'type' => 'room', 'floor' => 'lantai_2', 'building' => 'Blok Utara'],
            ['name' => 'R. 41', 'type' => 'room', 'floor' => 'lantai_2', 'building' => 'Blok Utara'],
            ['name' => 'R. 42', 'type' => 'room', 'floor' => 'lantai_2', 'building' => 'Blok Utara'],

            // -- R. Aula, Lab, Gudang IT (Lantai 2) --
            ['name' => 'R. Aula', 'type' => 'room', 'floor' => 'lantai_2', 'building' => 'Gedung Utama'],
            ['name' => 'Lab Komputer', 'type' => 'room', 'floor' => 'lantai_2', 'building' => 'Gedung Utama'],
            ['name' => 'Gudang IT', 'type' => 'room', 'floor' => 'lantai_2', 'building' => 'Gedung Utama'],
        ];

        foreach ($locations as $location) {
            Location::create($location);
        }
    }
}
