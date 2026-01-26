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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            // Relaciona com a tabela users (criador da transação)
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            $table->decimal('valor', 10, 2); 
            $table->string('cpf');
            $table->string('status')->default('Em processamento');
            $table->string('documento')->nullable(); // Caminho do arquivo PDF/Imagem
            
            $table->softDeletes(); // Requisito do desafio (Excluir sem apagar do banco)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};