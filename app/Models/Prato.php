<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'categoria_id',
    'nome',
    'descricao',
    'preco',
    'tempo_preparo',
    'data_lancamento',
    'vegetariano',
])]
class Prato extends Model
{
    protected function casts(): array
    {
        return [
            'preco' => 'decimal:2',
            'tempo_preparo' => 'integer',
            'data_lancamento' => 'date',
            'vegetariano' => 'boolean',
        ];
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class); //relacao N - varios pratos para uma categoria
    }
}