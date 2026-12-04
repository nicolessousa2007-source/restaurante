<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\View\View;

class CategoriaController extends Controller
{
    public function show(Categoria $categoria): View
    {
        $categoria->load([
            'pratos' => fn ($query) => $query->orderBy('nome'),
        ]);

        return view('categorias.show', [
            'categoria' => $categoria,
        ]);
    }
}