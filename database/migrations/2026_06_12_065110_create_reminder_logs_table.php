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
    Schema::create('reminder_logs', function (Blueprint $table) {
        $table->id();
        $table->foreignId('payment_id')->nullable()->constrained()->nullOnDelete();
        $table->foreignId('student_id')->nullable()->constrained()->nullOnDelete();
        $table->foreignId('fee_type_id')->nullable()->constrained()->nullOnDelete();
        $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();

        $table->string('guardian_phone')->nullable();
        $table->text('message')->nullable();

        $table->enum('status', ['success', 'failed'])->default('success');
        $table->text('note')->nullable();
        $table->timestamp('sent_at')->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reminder_logs');
    }
};
