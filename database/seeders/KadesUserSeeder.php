<?php

namespace Database\Seeders;

use App\Models\Biodata;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class KadesUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $email = env('SEED_KADES_EMAIL', 'kades@ciasmara.desa.id');
        $nik = env('SEED_KADES_NIK', '3201010101010101');
        $password = env('SEED_KADES_PASSWORD', 'password');

        $kadesUser = User::updateOrCreate(
            ['email' => $email],
            [
                'email' => $email,
                'password' => Hash::make($password),
                'role' => 'kades',
                'email_verified_at' => now(),
                'is_approved' => true,
            ]
        );

        Biodata::updateOrCreate(
            ['user_id' => $kadesUser->id],
            [
                'name' => 'Kepala Desa Ciasmara',
                'nik' => $nik,
                'gender' => 'L',
                'birth_date' => '1970-01-01',
                'address' => 'Kantor Desa Ciasmara',
                'phone' => '081200000000',
                'kk_number' => $nik,
            ]
        );
    }
}
