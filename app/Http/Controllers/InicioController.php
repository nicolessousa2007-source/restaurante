<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Prato;
use Illuminate\View\View;

class InicioController extends Controller
{
    public function index(): View
    {
        $categorias = Categoria::withCount('pratos')
            ->orderBy('nome')
            ->get();

        $pratosRecentes = Prato::with('categoria')
            ->orderByDesc('data_lancamento')
            ->take(3)
            ->get();

        return view('inicio', [
            'categorias' => $categorias,
            'pratosRecentes' => $pratosRecentes,
        ]);
    }
}