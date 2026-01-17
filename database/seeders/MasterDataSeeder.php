<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProgramStudi;
use App\Models\Ruangan;
use App\Models\AcademicYear;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        // Program Studi
        ProgramStudi::create(['code' => 'TI', 'name' => 'Teknik Informatika']);
        ProgramStudi::create(['code' => 'SI', 'name' => 'Sistem Informasi']);

        // Ruangan
        Ruangan::create(['code' => 'LB01', 'name' => 'Lab Komputer 1', 'capacity' => 30, 'type' => 'lab']);
        Ruangan::create(['code' => 'TH01', 'name' => 'Ruang Teori 1', 'capacity' => 40, 'type' => 'theory']);

        // Academic Year
        AcademicYear::create(['name' => '2025/2026', 'semester' => 'odd', 'is_active' => true]);
    }
}
