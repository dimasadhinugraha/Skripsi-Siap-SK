<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Decrypt all existing NIK values
        $biodatas = DB::table('biodatas')->get();
        
        foreach ($biodatas as $biodata) {
            try {
                // Try to decrypt the NIK
                $decryptedNik = decrypt($biodata->nik);
                
                // Update with decrypted value
                DB::table('biodatas')
                    ->where('id', $biodata->id)
                    ->update(['nik' => $decryptedNik]);
            } catch (\Exception $e) {
                // If decryption fails, the value might already be plain text
                // or there's an issue - log it but continue
                \Log::warning("Failed to decrypt NIK for biodata ID {$biodata->id}: " . $e->getMessage());
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Re-encrypt all NIK values
        $biodatas = DB::table('biodatas')->get();
        
        foreach ($biodatas as $biodata) {
            try {
                // Encrypt the NIK
                $encryptedNik = encrypt($biodata->nik);
                
                // Update with encrypted value
                DB::table('biodatas')
                    ->where('id', $biodata->id)
                    ->update(['nik' => $encryptedNik]);
            } catch (\Exception $e) {
                \Log::warning("Failed to encrypt NIK for biodata ID {$biodata->id}: " . $e->getMessage());
            }
        }
    }
};
