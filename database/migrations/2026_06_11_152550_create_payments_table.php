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
    Schema::create('payments', function (Blueprint $table) {
        $table->id();

        $table->string('transaction_number')->unique();

        $table->foreignId('student_id')->constrained()->cascadeOnDelete();
        $table->foreignId('fee_type_id')->constrained()->cascadeOnDelete();
        $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();

        $table->string('period_month')->nullable();
        $table->string('period_year')->nullable();

        $table->decimal('bill_amount', 15, 2)->default(0);
        $table->decimal('paid_amount', 15, 2)->default(0);
        $table->decimal('remaining_amount', 15, 2)->default(0);

        $table->enum('payment_method', ['cash', 'transfer'])->default('cash');
        $table->enum('status', ['paid', 'installment', 'unpaid'])->default('unpaid');

        $table->date('payment_date');
        $table->text('note')->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
