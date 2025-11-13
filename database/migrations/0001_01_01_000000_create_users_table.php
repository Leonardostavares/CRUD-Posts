<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id()->primary();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->timestamps();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary(); // Chave primária da sessão (ID)
            $table->foreignId('user_id')->nullable()->index(); // ID opcional do usuário autenticado
            $table->string('ip_address', 45)->nullable(); // Endereço IP do cliente
            $table->text('user_agent')->nullable(); // Informações do navegador/agente
            $table->longText('payload'); // Dados serializados da sessão
            $table->integer('last_activity')->index(); // Timestamp da última atividade
        });
    }   

    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
