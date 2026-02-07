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
        Schema::create('biodatas', function (Blueprint $table) {
            $table->string('nik', 16)->primary();
            $table->string('user_email');
            $table->string('name')->nullable();
            $table->string('kk_number');
            $table->enum('gender', ['L', 'P']);
            $table->date('birth_date');
            $table->text('address');
            $table->string('phone')->nullable();
            $table->string('rt_code')->nullable();
            $table->string('rw_code')->nullable();
            $table->string('agama')->nullable();
            $table->boolean('is_verified')->default(false);
            $table->timestamp('verified_at')->nullable();
            $table->string('verified_by_email')->nullable();
            $table->string('ktp_photo')->nullable();
            $table->string('kk_photo')->nullable();
            $table->timestamps();

            $table->foreign('user_email')->references('email')->on('users')->onDelete('cascade');
            $table->foreign('verified_by_email')->references('email')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('biodatas');
    }
};
