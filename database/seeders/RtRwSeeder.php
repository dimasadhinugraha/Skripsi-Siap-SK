<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RtRwOfficial;

class RtRwSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create RW Officials (1-11)
        for ($rw = 1; $rw <= 11; $rw++) {
            RtRwOfficial::updateOrCreate(
                [
                    'code' => 'RW-' . str_pad($rw, 2, '0', STR_PAD_LEFT),
                ],
                [
                    'type' => 'rw',
                    'number' => $rw,
                    'name' => 'RW ' . str_pad($rw, 2, '0', STR_PAD_LEFT),
                    'phone' => '0812000000' . str_pad($rw, 2, '0', STR_PAD_LEFT),
                    'user_email' => null,
                ]
            );
        }

        // Create RT Officials (1-34)
        for ($rt = 1; $rt <= 34; $rt++) {
            RtRwOfficial::updateOrCreate(
                [
                    'code' => 'RT-' . str_pad($rt, 2, '0', STR_PAD_LEFT),
                ],
                [
                    'type' => 'rt',
                    'number' => $rt,
                    'name' => 'RT ' . str_pad($rt, 3, '0', STR_PAD_LEFT),
                    'phone' => '08210000' . str_pad($rt, 4, '0', STR_PAD_LEFT),
                    'user_email' => null,
                ]
            );
        }
    }
}
