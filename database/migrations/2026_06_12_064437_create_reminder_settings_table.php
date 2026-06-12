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
    Schema::create('reminder_settings', function (Blueprint $table) {
        $table->id();
        $table->foreignId('fee_type_id')->nullable()->constrained()->nullOnDelete();
        $table->unsignedTinyInteger('first_reminder_day')->nullable();
        $table->unsignedTinyInteger('second_reminder_day')->nullable();
        $table->unsignedTinyInteger('third_reminder_day')->nullable();
        $table->text('message_template')->nullable();
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reminder_settings');
    }
};
