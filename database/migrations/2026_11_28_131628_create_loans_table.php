<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained("users")->cascadeOnDelete();
            $table->foreignId('book_id')->constrained("books")->cascadeOnDelete();
            $table->unsignedInteger('quantity')->default(1);
            $table->date('loan_date');
            $table->date('return_date');
            $table->enum('status', ['preparing', 'sent', 'received'])->default('preparing');
            $table->enum('payment_status', ['unpaid', 'paid'])->default('unpaid');
            $table->decimal('price', 10, 2)->nullable();
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
