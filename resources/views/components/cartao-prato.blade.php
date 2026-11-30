@props(['prato'])

<article {{ $attributes->merge(['class' => 'cartao']) }}>
    <span class="etiqueta etiqueta-{{ $prato->categoria?->slug ?? 'sem-categoria' }}">
        {{ $prato->categoria?->nome ?? 'Sem categoria' }}
    </span>

    @if ($prato->vegetariano)
        <span class="etiqueta etiqueta-vegetariano">Vegetariano</span>
    @endif

    <h3>
        <a href="{{ route('pratos.show', $prato) }}">{{ $prato->nome }}</a>
    </h3>

    <p>{{ number_format((float) $prato->preco, 2, ',', '.') }} € · {{ $prato->tempo_preparo }} min</p>
    <p>Lançamento: {{ $prato->data_lancamento->format('d/m/Y') }}</p>
</article>