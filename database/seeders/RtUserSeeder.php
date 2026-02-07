<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Biodata;
use App\Models\RtRwOfficial;

class RtUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all RW users
        $rwUsers = User::where('role', 'rw')->orderBy('email')->get();

        // Create 4 RT users for each RW (total 32 RT for 8 RW)
        foreach ($rwUsers as $rwIndex => $rwUser) {
            for ($i = 1; $i <= 4; $i++) {
                $rtNumber = ($rwIndex * 4) + $i;
                $email = 'rt' . str_pad($rtNumber, 2, '0', STR_PAD_LEFT) . '@ciasmara.desa.id';
                $rtName = 'RT ' . str_pad($rtNumber, 2, '0', STR_PAD_LEFT);

                $user = User::updateOrCreate(
                    ['email' => $email],
                    [
                        'email' => $email,
                        'username' => 'rt' . str_pad($rtNumber, 2, '0', STR_PAD_LEFT),
                        'password' => Hash::make('password'),
                        'role' => 'rt',
                        'email_verified_at' => now(),
                        'is_approved' => true,
                    ]
                );

                Biodata::updateOrCreate(
                    ['user_email' => $user->email],
                    [
                        'name' => $rtName,
                        'nik' => '9876543210' . str_pad($rtNumber, 6, '0', STR_PAD_LEFT),
                        'gender' => 'L',
                        'birth_date' => '1975-01-01',
                        'address' => 'Alamat RT ' . str_pad($i, 2, '0', STR_PAD_LEFT) . ' RW ' . ($rwIndex + 1),
                        'phone' => '08210000' . str_pad($rtNumber, 4, '0', STR_PAD_LEFT),
                        'kk_number' => '32010101' . str_pad($rtNumber, 8, '0', STR_PAD_LEFT),
                    ]
                );

                // Link user to RT Official
                $rtOfficial = RtRwOfficial::where('type', 'rt')
                    ->where('number', $rtNumber)
                    ->first();

                if ($rtOfficial) {
                    $rtOfficial->update([
                        'user_email' => $user->email,
                        'name' => $rtName,
                        'phone' => '08210000' . str_pad($rtNumber, 4, '0', STR_PAD_LEFT),
                    ]);
                }
            }
        }
    }
}
