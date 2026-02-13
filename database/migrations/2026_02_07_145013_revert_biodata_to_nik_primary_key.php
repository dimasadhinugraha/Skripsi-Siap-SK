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
        Schema::table('biodatas', function (Blueprint $table) {
            // Drop the id column
            $table->dropColumn('id');
            
            // Change nik from text to string(16) and make it unique
            $table->string('nik', 16)->unique()->change();
            
            // Set nik as primary key
            $table->primary('nik');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('biodatas', function (Blueprint $table) {
            // Drop primary key from nik
            $table->dropPrimary(['nik']);
            
            // Drop unique constraint from nik
            $table->dropUnique(['nik']);
            
            // Change nik back to text
            $table->text('nik')->change();
            
            // Add id column back as primary key
            $table->bigIncrements('id')->first();
        });
    }
};
