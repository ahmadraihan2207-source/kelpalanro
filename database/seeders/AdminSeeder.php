<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $seedPassword = env('ADMIN_SEED_PASSWORD');
        if (app()->isProduction() && empty($seedPassword)) {
            throw new \RuntimeException('ADMIN_SEED_PASSWORD wajib diatur saat menjalankan AdminSeeder di production.');
        }

        $hashedPassword = Hash::make($seedPassword ?: 'PalanroAdmin#2026!');

        $adminUser = User::firstOrCreate(
            ['email' => 'admin@palanro.id'],
            [
                'id_user' => 'USR-ADMIN-001',
                'nama' => 'Khaerul Ihwan, S.Kom., M.AP.',
                'email' => 'admin@palanro.id',
                'password' => $hashedPassword,
                'role' => 'admin',
            ]
        );

        Admin::firstOrCreate(
            ['id_admin' => 'ADM-001'],
            [
                'id_admin' => 'ADM-001',
                'user_id' => $adminUser->id_user,
                'nama' => 'Khaerul Ihwan, S.Kom., M.AP.',
                'nik' => '7311050101850001',
                'jenis_kelamin' => 'Laki-laki',
                'tempat_lahir' => 'Barru',
                'tanggal_lahir' => '1985-01-01',
                'kewarganegaraan' => 'WNI',
                'pekerjaan' => 'Kepala Kelurahan Palanro',
                'agama' => 'Islam',
                'alamat' => 'Jl. Veteran No. 01, Palanro, Kec. Mallusetasi, Kab. Barru',
                'no_hp' => '081234567890',
                'pas_foto' => '/images/lurah.jpg',
                'username' => 'admin',
                'email' => 'admin@palanro.id',
                'password' => $hashedPassword,
                'role' => 'admin',
            ]
        );
    }
}

