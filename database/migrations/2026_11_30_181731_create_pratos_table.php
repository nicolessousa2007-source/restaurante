<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pratos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('categoria_id')->constrained('categorias')->cascadeOnDelete();
            $table->string('nome', 120);
            $table->text('descricao');
            $table->decimal('preco', 6, 2)->unsigned();
            $table->unsignedSmallInteger('tempo_preparo');
            $table->date('data_lancamento');
            $table->boolean('vegetariano')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pratos');
    }
};