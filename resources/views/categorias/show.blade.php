@extends('layouts.app')

@section('titulo', $categoria->nome)

@section('conteudo')
    <p><a href="{{ route('inicio') }}" role="button" class="botao">Voltar ao início</a></p>

    <h1>{{ $categoria->nome }}</h1>

    @if ($categoria->descricao)
        <p>{{ $categoria->descricao }}</p>
    @endif

    <hr>

    <h2>Pratos desta categoria ({{ $categoria->pratos->count() }})</h2>

    @if ($categoria->pratos->isEmpty())
        <x-alerta tipo="aviso">Ainda não existem pratos associados a esta categoria.</x-alerta>
    @else
        <div class="grelha">
            @foreach ($categoria->pratos as $prato)
                <x-cartao-prato :prato="$prato" />
            @endforeach
        </div>
    @endif
@endsection