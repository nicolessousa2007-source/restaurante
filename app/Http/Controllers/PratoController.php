<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Prato;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PratoController extends Controller
{
    public function index(Request $request): View
    {
        $categorias = Categoria::orderBy('nome')->get();

        $categoriaSlug = $request->query('categoria');
        $vegetariano = $request->query('vegetariano');

        $query = Prato::with('categoria')->orderBy('nome');

        if ($categoriaSlug) {
            $query->whereHas('categoria', function ($q) use ($categoriaSlug) {
                $q->where('slug', $categoriaSlug);
            });
        }

        if ($vegetariano === '1') {
            $query->where('vegetariano', true);
        }

        $pratos = $query->get();

        return view('pratos.index', [
            'pratos' => $pratos,
            'categorias' => $categorias,
            'categoriaAtual' => $categoriaSlug,
            'apenasVegetarianos' => $vegetariano === '1',
        ]);
    }

    public function show(Prato $prato): View
    {
        $prato->load('categoria');

        return view('pratos.show', [
            'prato' => $prato,
        ]);
    }
}