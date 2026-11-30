@extends('layouts.app')

@section('titulo', $prato->nome)

@section('conteudo')
    <p><a href="{{ route('pratos.index') }}" role="button" class="botao">Voltar à ementa</a></p>

    <h1>{{ $prato->nome }}</h1>

    @if ($prato->vegetariano)
        <x-alerta tipo="info">Prato adequado para opção vegetariana.</x-alerta>
    @endif

    @if ($prato->descricao)
        <p>{{ $prato->descricao }}</p>
    @endif

    <p><strong>Categoria:</strong> {{ $prato->categoria?->nome ?? 'Sem categoria' }}</p>
    <p><strong>Preço:</strong> {{ number_format((float) $prato->preco, 2, ',', '.') }} €</p>
    <p><strong>Tempo médio de preparo:</strong> {{ $prato->tempo_preparo }} minutos</p>
    <p><strong>Data de lançamento:</strong> {{ $prato->data_lancamento->format('d/m/Y') }}</p>
@endsection