<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Handle foreign keys in referencing tables first
        if (Schema::hasTable('transfer_requests')) {
            Schema::table('transfer_requests', function (Blueprint $table) {
                // Drop existing foreign key that references family_members.nik
                // We use an array for dropForeign to identify the key by column name
                $table->dropForeign(['family_member_nik']);

                // Add family_member_id to match the code's expectation
                $table->unsignedBigInteger('family_member_id')->after('id')->nullable();
            });
        }

        // 2. Modify family_members table
        Schema::table('family_members', function (Blueprint $table) {
            // Drop current primary key (nik)
            $table->dropPrimary(['nik']);

            // Add id as primary key at the beginning of table
            $table->bigIncrements('id')->first();

            // Change nik and other sensitive fields to text to support encryption
            $table->text('nik')->change();
        });

        // 3. Complete transfer_requests table update if it exists
        if (Schema::hasTable('transfer_requests')) {
            Schema::table('transfer_requests', function (Blueprint $table) {
                // Remove the old nik column
                $table->dropColumn('family_member_nik');

                // Add new foreign key referencing the new id column
                $table->foreign('family_member_id')->references('id')->on('family_members')->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop foreign key first
        if (Schema::hasTable('transfer_requests')) {
            Schema::table('transfer_requests', function (Blueprint $table) {
                $table->dropForeign(['family_member_id']);
                $table->string('family_member_nik', 16)->after('id');
                $table->dropColumn('family_member_id');
            });
        }

        Schema::table('family_members', function (Blueprint $table) {
            $table->dropColumn('id');
            $table->string('nik', 16)->change();
            $table->primary('nik');
        });

        if (Schema::hasTable('transfer_requests')) {
            Schema::table('transfer_requests', function (Blueprint $table) {
                $table->foreign('family_member_nik')->references('nik')->on('family_members')->onDelete('cascade');
            });
        }
    }
};
