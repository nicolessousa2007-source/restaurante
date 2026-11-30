<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nome', 'slug', 'descricao'])]
class Categoria extends Model
{
    public function pratos(): HasMany
    {
        return $this->hasMany(Prato::class); //relacao 1 - uma categoria tem varios pratos
    }
}