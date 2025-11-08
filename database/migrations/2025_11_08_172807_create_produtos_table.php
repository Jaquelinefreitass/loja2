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
  Schema::create('produtos', function (Blueprint $table) {
    $table->id();
    $table->foreignId('categoria_id')->constrained()->cascadeOnDelete();
    $table->string('nome');
    $table->text('descricao')->nullable();
    $table->decimal('preco',10,2);
    $table->integer('estoque')->default(0);
    $table->timestamps();
    $table->unique(['categoria_id','nome']);
  });
}


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('produtos');
    }
};
