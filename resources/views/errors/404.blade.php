@extends('layouts.app')

@section('titulo', '404 - Página não encontrada')

@section('conteudo')
    <p><a href="{{ route('pratos.index') }}" role="button" class="botao">Voltar à ementa</a></p>

    <h1>404 - Página não encontrada</h1>
    <hr>

    <x-alerta tipo="aviso">
        A página ou o prato que procuras não existe ou já não está disponível.
    </x-alerta>

    <p><a href="{{ route('inicio') }}">Ir para a página inicial</a></p>
@endsection