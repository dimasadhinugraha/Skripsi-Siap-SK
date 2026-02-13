<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Step 1: Decrypt all existing NIK values in family_members
        $familyMembers = DB::table('family_members')->get();
        
        foreach ($familyMembers as $member) {
            try {
                // Try to decrypt the NIK
                $decryptedNik = decrypt($member->nik);
                
                // If decrypted value is different from current value, update it
                if ($decryptedNik !== $member->nik) {
                    DB::table('family_members')
                        ->where('nik', $member->nik)
                        ->update(['nik' => $decryptedNik]);
                }
            } catch (\Exception $e) {
                // If decryption fails, the value is already plain text - skip
            }
        }
        
        // Step 2: Handle transfer_requests - add family_member_nik if not exists
        if (Schema::hasTable('transfer_requests')) {
            if (!Schema::hasColumn('transfer_requests', 'family_member_nik')) {
                Schema::table('transfer_requests', function (Blueprint $table) {
                    $table->string('family_member_nik', 16)->nullable()->after('id');
                    $table->foreign('family_member_nik')
                        ->references('nik')
                        ->on('family_members')
                        ->onDelete('cascade');
                });
            }
            
            // If there's family_member_id column, migrate data and remove it
            if (Schema::hasColumn('transfer_requests', 'family_member_id')) {
                $transferRequests = DB::table('transfer_requests')->get();
                foreach ($transferRequests as $request) {
                    if ($request->family_member_id) {
                        $familyMember = DB::table('family_members')
                            ->where('id', $request->family_member_id)
                            ->first();
                        
                        if ($familyMember) {
                            DB::table('transfer_requests')
                                ->where('id', $request->id)
                                ->update(['family_member_nik' => $familyMember->nik]);
                        }
                    }
                }
                
                Schema::table('transfer_requests', function (Blueprint $table) {
                    try {
                        $table->dropForeign(['family_member_id']);
                    } catch (\Exception $e) {
                        \Log::warning("Foreign key family_member_id not found: " . $e->getMessage());
                    }
                    $table->dropColumn('family_member_id');
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop foreign key and column from transfer_requests
        if (Schema::hasTable('transfer_requests') && Schema::hasColumn('transfer_requests', 'family_member_nik')) {
            Schema::table('transfer_requests', function (Blueprint $table) {
                try {
                    $table->dropForeign(['family_member_nik']);
                } catch (\Exception $e) {
                    \Log::warning("Foreign key family_member_nik not found: " . $e->getMessage());
                }
                $table->dropColumn('family_member_nik');
            });
        }
        
        // Note: We don't re-encrypt the NIK values in the down migration
        // as that would require the original encryption state
        // The structure remains the same (nik as primary key)
    }
};
