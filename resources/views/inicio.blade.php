@extends('layouts.app')

@section('titulo', 'Início')

@push('estilos')
    <style>
        .etiqueta-entradas { color: #1f6f8b; }
        .etiqueta-pratos-principais { color: #8a2044; }
        .etiqueta-sobremesas { color: #8a5a00; }
    </style>
@endpush

@section('conteudo')
    <h1>{{ config('app.name') }}</h1>
    <p>Ementa da casa, categorias e especialidades com opções para todos os gostos.</p>
    <p><a href="{{ route('pratos.index') }}" role="button" class="botao">Ver ementa completa</a></p>

    <h2>Pratos por categoria</h2>
    <ul>
        @foreach ($categorias as $categoria)
            <li>
                <a href="{{ route('categorias.show', $categoria) }}"  class="etiqueta-{{ $categoria->slug }}">{{ $categoria->nome }}</a>
                <span>({{ $categoria->pratos_count }} {{ $categoria->pratos_count === 1 ? 'prato' : 'pratos' }})</span>
            </li>
        @endforeach
    </ul>

    <h2>Novidades na ementa</h2>
    <div class="grelha">
        @forelse ($pratosRecentes as $prato)
            <x-cartao-prato :prato="$prato" />
        @empty
            <x-alerta tipo="aviso">Ainda não há pratos registados.</x-alerta>
        @endforelse
    </div>
@endsection