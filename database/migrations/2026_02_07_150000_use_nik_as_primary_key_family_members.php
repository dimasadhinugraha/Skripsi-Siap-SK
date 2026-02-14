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
                        ->where('id', $member->id)
                        ->update(['nik' => $decryptedNik]);
                }
            } catch (\Exception $e) {
                // If decryption fails, the value is already plain text - skip
            }
        }
        
        // Step 2: Handle transfer_requests - migrate data from family_member_id to family_member_nik
        if (Schema::hasTable('transfer_requests')) {
            // If there's family_member_id column, migrate data first
            if (Schema::hasColumn('transfer_requests', 'family_member_id')) {
                // Add family_member_nik column if not exists
                if (!Schema::hasColumn('transfer_requests', 'family_member_nik')) {
                    Schema::table('transfer_requests', function (Blueprint $table) {
                        $table->string('family_member_nik', 16)->nullable()->after('id');
                    });
                }
                
                // Migrate data from family_member_id to family_member_nik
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
                
                // Drop the family_member_id foreign key and column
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
        
        // Step 3: Change family_members primary key from id to nik
        Schema::table('family_members', function (Blueprint $table) {
            // Drop the id column
            $table->dropColumn('id');
            
            // Change nik from text to string(16) and make it unique
            $table->string('nik', 16)->unique()->change();
            
            // Set nik as primary key
            $table->primary('nik');
        });
        
        // Step 4: Add foreign key constraint to transfer_requests
        if (Schema::hasTable('transfer_requests') && Schema::hasColumn('transfer_requests', 'family_member_nik')) {
            Schema::table('transfer_requests', function (Blueprint $table) {
                $table->foreign('family_member_nik')
                    ->references('nik')
                    ->on('family_members')
                    ->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Step 1: Drop foreign key from transfer_requests
        if (Schema::hasTable('transfer_requests') && Schema::hasColumn('transfer_requests', 'family_member_nik')) {
            Schema::table('transfer_requests', function (Blueprint $table) {
                try {
                    $table->dropForeign(['family_member_nik']);
                } catch (\Exception $e) {
                    \Log::warning("Foreign key family_member_nik not found: " . $e->getMessage());
                }
            });
        }
        
        // Step 2: Revert family_members primary key from nik to id
        Schema::table('family_members', function (Blueprint $table) {
            // Drop primary key from nik
            $table->dropPrimary(['nik']);
            
            // Drop unique constraint from nik
            $table->dropUnique(['nik']);
            
            // Change nik back to text
            $table->text('nik')->change();
            
            // Add id column back as primary key
            $table->bigIncrements('id')->first();
        });
        
        // Step 3: Migrate data from family_member_nik back to family_member_id in transfer_requests
        if (Schema::hasTable('transfer_requests') && Schema::hasColumn('transfer_requests', 'family_member_nik')) {
            // Add family_member_id column
            Schema::table('transfer_requests', function (Blueprint $table) {
                $table->unsignedBigInteger('family_member_id')->after('id')->nullable();
            });
            
            // Migrate data back
            $transferRequests = DB::table('transfer_requests')->get();
            foreach ($transferRequests as $request) {
                if ($request->family_member_nik) {
                    $familyMember = DB::table('family_members')
                        ->where('nik', $request->family_member_nik)
                        ->first();
                    
                    if ($familyMember) {
                        DB::table('transfer_requests')
                            ->where('id', $request->id)
                            ->update(['family_member_id' => $familyMember->id]);
                    }
                }
            }
            
            // Drop family_member_nik column and add foreign key for family_member_id
            Schema::table('transfer_requests', function (Blueprint $table) {
                $table->dropColumn('family_member_nik');
                $table->foreign('family_member_id')
                    ->references('id')
                    ->on('family_members')
                    ->onDelete('cascade');
            });
        }
        
        // Note: We don't re-encrypt the NIK values in the down migration
        // as that would require the original encryption state
    }
};
