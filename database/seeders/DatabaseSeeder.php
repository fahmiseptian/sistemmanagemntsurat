<?php

namespace Database\Seeders;

use App\Models\LetterCategory;
use App\Models\User;
use App\Services\LetterTemplateService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin TU',
            'email' => 'admin@sms.test',
            'password' => Hash::make('password'),
            'role' => User::ROLE_ADMIN,
        ]);

        User::create([
            'name' => 'Kepala Sekolah',
            'email' => 'kepsek@sms.test',
            'password' => Hash::make('password'),
            'role' => User::ROLE_KEPALA_SEKOLAH,
        ]);

        User::create([
            'name' => 'Budi Santoso',
            'email' => 'guru@sms.test',
            'password' => Hash::make('password'),
            'role' => User::ROLE_GURU,
        ]);

        User::create([
            'name' => 'Siti Aminah',
            'email' => 'ortu@sms.test',
            'password' => Hash::make('password'),
            'role' => User::ROLE_ORANG_TUA,
        ]);

        $categories = [
            'Surat Mutasi Masuk',
            'Surat Keterangan Sekolah',
            'Surat Rekomendasi',
            'Surat Izin',
        ];

        foreach ($categories as $name) {
            LetterCategory::create([
                'name' => $name,
                'template_type' => 'manual',
                'template_html' => LetterTemplateService::defaultTemplate('422.1/018/UPT SDN.P1/IV /2026'),
            ]);
        }
    }
}
