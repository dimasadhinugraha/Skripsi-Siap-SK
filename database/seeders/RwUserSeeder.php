<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Biodata;
use App\Models\RtRwOfficial;

class RwUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 8 RW users and link them to RT/RW Officials
        for ($i = 1; $i <= 8; $i++) {
            $email = 'rw' . $i . '@ciasmara.desa.id';
            $rwName = 'RW ' . $i;

            $user = User::updateOrCreate(
                ['email' => $email],
                [
                    'email' => $email,
                    'username' => 'rw' . $i,
                    'password' => Hash::make('password'),
                    'role' => 'rw',
                    'email_verified_at' => now(),
                    'is_approved' => true,
                ]
            );

            Biodata::updateOrCreate(
                ['user_email' => $user->email],
                [
                    'name' => $rwName,
                    'nik' => '1234567890' . str_pad($i, 6, '0', STR_PAD_LEFT),
                    'gender' => 'L',
                    'birth_date' => '1970-01-01',
                    'address' => 'Alamat RW ' . $i,
                    'phone' => '0812000000' . $i,
                    'kk_number' => '32010101010000' . $i,
                ]
            );

            // Link user to RW Official
            $rwOfficial = RtRwOfficial::where('type', 'rw')
                ->where('number', $i)
                ->first();

            if ($rwOfficial) {
                $rwOfficial->update([
                    'user_email' => $user->email,
                    'name' => $rwName,
                    'phone' => '0812000000' . $i,
                ]);
            }
        }
    }
}
