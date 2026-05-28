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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nome do produto
            $table->enum('category', ['Alimentos', 'Bebidas', 'Limpeza', 'Higiene']); // Categoria
            $table->decimal('price', 8, 2); // Preço em reais (até 999.999,99)
            $table->integer('quantity')->default(0); // Quantidade em estoque
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
