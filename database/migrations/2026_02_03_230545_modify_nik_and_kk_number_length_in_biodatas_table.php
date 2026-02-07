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
        Schema::table('biodatas', function (Blueprint $table) {
            // NIK and KK Number are encrypted, so they need more space.
            // Using text is safer for encrypted data to avoid truncation.
            $table->text('nik')->change();
            $table->text('kk_number')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('biodatas', function (Blueprint $table) {
            $table->string('nik', 16)->change();
            $table->string('kk_number', 255)->change();
        });
    }
};
