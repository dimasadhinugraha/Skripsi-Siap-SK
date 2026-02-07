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
        Schema::create('letter_approvals', function (Blueprint $table) {
            $table->id(); // Use auto-increment integer ID instead of UUID
            $table->string('letter_request_number');
            $table->string('approved_by_email');
            $table->enum('approval_level', ['rt', 'rw', 'admin']); // Level persetujuan
            $table->enum('status', ['approved', 'rejected']);
            $table->text('notes')->nullable(); // Catatan dari approver
            $table->timestamp('processed_at')->useCurrent();
            $table->timestamps();

            // Ensure one approval per level per request
            $table->unique(['letter_request_number', 'approval_level']);

            $table->foreign('letter_request_number')->references('request_number')->on('letter_requests')->onDelete('cascade');
            $table->foreign('approved_by_email')->references('email')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('letter_approvals');
    }
};
