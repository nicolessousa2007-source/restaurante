<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        Categoria::create([
            'nome' => 'Entradas',
            'slug' => 'entradas',
            'descricao' => 'Pequenas porções para abrir o apetite.',
        ]);

        Categoria::create([
            'nome' => 'Pratos Principais',
            'slug' => 'pratos-principais',
            'descricao' => 'Pratos principais da casa, com opções variadas.',
        ]);

        Categoria::create([
            'nome' => 'Sobremesas',
            'slug' => 'sobremesas',
            'descricao' => 'Doces da casa para terminar a refeição.',
        ]);
    }
}