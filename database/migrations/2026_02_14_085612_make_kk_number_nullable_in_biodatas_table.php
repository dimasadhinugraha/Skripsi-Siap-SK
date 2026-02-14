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
        // First, update any NULL kk_number values with a default value
        DB::table('biodatas')
            ->whereNull('kk_number')
            ->update(['kk_number' => '0000000000000000']);
        
        Schema::table('biodatas', function (Blueprint $table) {
            $table->text('kk_number')->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('biodatas', function (Blueprint $table) {
            $table->text('kk_number')->nullable()->change();
        });
    }
};
