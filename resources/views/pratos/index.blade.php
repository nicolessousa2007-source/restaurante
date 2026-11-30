@extends('layouts.app')

@section('titulo', 'Ementa')

@section('conteudo')
    <p><a href="{{ route('inicio') }}" role="button" class="botao">Voltar ao início</a></p>

    <h1>
        Ementa
        @if ($categoriaAtual)
            - {{ $categorias->firstWhere('slug', $categoriaAtual)?->nome ?? $categoriaAtual }}
        @endif
        @if ($apenasVegetarianos)
            (Vegetarianos)
        @endif
    </h1>

    <hr>

    <div class="grelha-filtros">
        <div>
            <p><a href="{{ route('pratos.index') }}">Todos os pratos</a></p>
            <p><a href="{{ route('pratos.index', ['vegetariano' => '1', 'categoria' => $categoriaAtual]) }}">Apenas vegetarianos</a></p>
        </div>

        <div>
            @foreach ($categorias as $categoria)
                <p>
                    <a href="{{ route('pratos.index', ['categoria' => $categoria->slug, 'vegetariano' => $apenasVegetarianos ? '1' : null]) }}">
                        {{ $categoria->nome }}
                    </a>
                </p>
            @endforeach
        </div>
    </div>

    <hr>

    @if ($pratos->isEmpty())
        <x-alerta tipo="aviso">Não há pratos para mostrar com este filtro.</x-alerta>
    @else
        <table>
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Prato</th>
                    <th scope="col">Categoria</th>
                    <th scope="col">Preço</th>
                    <th scope="col">Preparo</th>
                    <th scope="col">Lançamento</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pratos as $prato)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <a href="{{ route('pratos.show', $prato) }}">{{ $prato->nome }}</a>
                            @if ($prato->vegetariano)
                                <span class="etiqueta etiqueta-vegetariano">Vegetariano</span>
                            @endif
                        </td>
                        <td>{{ $prato->categoria?->nome ?? 'Sem categoria' }}</td>
                        <td>{{ number_format((float) $prato->preco, 2, ',', '.') }} €</td>
                        <td>{{ $prato->tempo_preparo }} min</td>
                        <td>{{ $prato->data_lancamento->format('d/m/Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection