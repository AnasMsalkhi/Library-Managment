<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId("oreder_id")->constrained("orders")->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId("book_id")->constrained("books")->cascadeOnDelete()->cascadeOnUpdate();
            $table->integer("quantity");
            $table->date("borrow_date");
            $table->date("return_date");

            $table->timestamps();
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
