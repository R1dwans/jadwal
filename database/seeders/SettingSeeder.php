<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $defaultSettings = [
            'app_name' => 'Jadwal Kuliah',
            'faculty_name' => 'Fakultas Ilmu Komputer',
            'university_name' => 'Universitas XYZ',
            'faculty_address' => 'Jl. Pendidikan No. 123, Kota',
            'faculty_phone' => '(021) 123-4567',
            'faculty_email' => 'fakultas@university.ac.id',
            'display_refresh_interval' => '300', // seconds
            'display_show_logo' => 'true',
            'display_announcement_scroll' => 'true',
            'display_theme' => 'light',
            'semester_current' => 'Ganjil 2025/2026',
            'working_hours_start' => '07:00',
            'working_hours_end' => '21:00',
        ];

        foreach ($defaultSettings as $key => $value) {
            Setting::firstOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
    }
}
