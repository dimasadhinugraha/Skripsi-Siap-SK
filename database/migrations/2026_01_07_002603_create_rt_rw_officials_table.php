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
        Schema::create('rt_rw_officials', function (Blueprint $table) {
            $table->string('code')->primary();
            $table->enum('type', ['rt', 'rw']);
            $table->integer('number');
            $table->string('name');
            $table->string('phone')->nullable();
            $table->string('user_email')->nullable();
            $table->timestamps();

            $table->foreign('user_email')->references('email')->on('users')->onDelete('set null');
            $table->unique(['type', 'number']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rt_rw_officials');
    }
};
