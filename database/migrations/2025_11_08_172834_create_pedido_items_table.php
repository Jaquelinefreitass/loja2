<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
   public function up(): void {
  Schema::create('pedido_itens', function (Blueprint $table) {
    $table->id();
    $table->foreignId('pedido_id')->constrained()->cascadeOnDelete();
    $table->foreignId('produto_id')->constrained()->restrictOnDelete();
    $table->integer('quantidade');
    $table->decimal('preco_unitario',10,2);
    $table->decimal('subtotal',12,2);
    $table->timestamps();
    $table->unique(['pedido_id','produto_id']);
  });
}


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pedido_items');
    }
};
