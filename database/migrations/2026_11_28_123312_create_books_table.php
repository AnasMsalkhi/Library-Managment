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
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('author');//أسم المؤلف
            $table->integer('quantity');//الكمية المتوفرة في المكتبة
            $table->float('price');//سعر الاعارة
            $table->string('description');
            $table->enum('category',['history',
            'religion',
            'lifestyle',
            'IT',
            'horror',
            'adventure']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
