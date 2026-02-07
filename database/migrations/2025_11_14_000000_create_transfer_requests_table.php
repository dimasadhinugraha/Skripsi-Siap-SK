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
        Schema::create('transfer_requests', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('family_member_nik');
            $table->string('requested_by_email');
            $table->string('to_address')->nullable();
            $table->string('to_kk_number')->nullable();
            $table->text('reason')->nullable();
            $table->string('supporting_document')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->string('approved_by_email')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamps();

            $table->foreign('family_member_nik')->references('nik')->on('family_members')->onDelete('cascade');
            $table->foreign('requested_by_email')->references('email')->on('users')->onDelete('cascade');
            $table->foreign('approved_by_email')->references('email')->on('users')->onDelete('set null');

            $table->index(['family_member_nik', 'requested_by_email', 'status'], 'tr_nik_req_status_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transfer_requests');
    }
};
