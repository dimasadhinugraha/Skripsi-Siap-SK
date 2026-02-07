<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('letter_requests', function (Blueprint $table) {
            // Add rt_code and rw_code columns after user_email
            $table->string('rt_code')->nullable()->after('user_email')->comment('RT code that handles this request');
            $table->string('rw_code')->nullable()->after('rt_code')->comment('RW code that handles this request');
            
            // Add foreign keys
            $table->foreign('rt_code')->references('code')->on('rt_rw_officials')->onDelete('set null');
            $table->foreign('rw_code')->references('code')->on('rt_rw_officials')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('letter_requests', function (Blueprint $table) {
            // Drop foreign keys first
            $table->dropForeign(['rt_code']);
            $table->dropForeign(['rw_code']);
            
            // Drop columns
            $table->dropColumn(['rt_code', 'rw_code']);
        });
    }
};
