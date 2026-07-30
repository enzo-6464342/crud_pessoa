<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alunos', function (Blueprint $table) {
            $table->id(); // cria o campo id, chave primária auto incremento
            $table->string('nome'); // campo nome
            $table->string('email')->unique(); // campo email, com restrição de unicidade
            $table->string('curso'); // campo curso
            $table->timestamps(); // cria created_at e updated_at automaticamente
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alunos');
    }
};