<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Prato;
use Illuminate\Database\Seeder;

class PratoSeeder extends Seeder
{
    public function run(): void
    {
        $entradas = Categoria::where('slug', 'entradas')->firstOrFail()->id;
        $principais = Categoria::where('slug', 'pratos-principais')->firstOrFail()->id;
        $sobremesas = Categoria::where('slug', 'sobremesas')->firstOrFail()->id;

        $pratos = [
            [
                'categoria_id' => $entradas,
                'nome' => 'Pão de Alho com Queijo e Bacon',
                'descricao' => 'Pão rústico tostado com manteiga de alho, queijo derretido e bacon.',
                'preco' => 5.20,
                'tempo_preparo' => 12,
                'data_lancamento' => '2026-01-18',
                'vegetariano' => false,
            ],
            [
                'categoria_id' => $entradas,
                'nome' => 'Rissóis',
                'descricao' => 'Rissóis estaladiços por fora com recheio cremoso no interior.',
                'preco' => 4.80,
                'tempo_preparo' => 15,
                'data_lancamento' => '2026-02-04',
                'vegetariano' => false,
            ],
            [
                'categoria_id' => $entradas,
                'nome' => 'Tábua de Queijos',
                'descricao' => 'Seleção de queijos da casa acompanhada por tostas e doce.',
                'preco' => 7.50,
                'tempo_preparo' => 10,
                'data_lancamento' => '2026-03-11',
                'vegetariano' => true,
            ],
            [
                'categoria_id' => $principais,
                'nome' => 'Francesinha',
                'descricao' => 'Francesinha especial da casa com carnes variadas, queijo, ovo e molho quente.',
                'preco' => 14.50,
                'tempo_preparo' => 25,
                'data_lancamento' => '2026-01-25',
                'vegetariano' => false,
            ],
            [
                'categoria_id' => $principais,
                'nome' => 'Massa Carbonara',
                'descricao' => 'Massa envolvida em molho cremoso com ovo, queijo e bacon.',
                'preco' => 12.20,
                'tempo_preparo' => 18,
                'data_lancamento' => '2026-04-09',
                'vegetariano' => false,
            ],
            [
                'categoria_id' => $principais,
                'nome' => 'Lasanha',
                'descricao' => 'Lasanha tradicional de carne e molho cremoso gratinada no forno.',
                'preco' => 13.00,
                'tempo_preparo' => 30,
                'data_lancamento' => '2026-05-16',
                'vegetariano' => false,
            ],
            [
                'categoria_id' => $principais,
                'nome' => 'Lasanha Vegetariana',
                'descricao' => 'Lasanha gratinada no forno com legumes e queijo derretido.',
                'preco' => 12.50,
                'tempo_preparo' => 28,
                'data_lancamento' => '2026-06-21',
                'vegetariano' => true,
            ],
            [
                'categoria_id' => $principais,
                'nome' => 'Legumes à Brás',
                'descricao' => 'Legumes salteados envoltos com ovo cremoso e acompanhamento simples.',
                'preco' => 11.40,
                'tempo_preparo' => 20,
                'data_lancamento' => '2026-07-14',
                'vegetariano' => true,
            ],
            [
                'categoria_id' => $sobremesas,
                'nome' => 'Mousse de Chocolate',
                'descricao' => 'Mousse caseira cremosa de chocolate servida fresca.',
                'preco' => 4.20,
                'tempo_preparo' => 12,
                'data_lancamento' => '2026-02-27',
                'vegetariano' => true,
            ],
            [
                'categoria_id' => $sobremesas,
                'nome' => 'Bolo de Bolacha',
                'descricao' => 'Sobremesa tradicional em camadas com bolacha e creme suave.',
                'preco' => 4.00,
                'tempo_preparo' => 10,
                'data_lancamento' => '2026-08-05',
                'vegetariano' => true,
            ],
        ];

        foreach ($pratos as $prato) {
            Prato::create($prato);
        }
    }
}