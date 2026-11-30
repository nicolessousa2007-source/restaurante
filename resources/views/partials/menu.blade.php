<header class="topo">
    <div class="contentor">
        <nav aria-label="Navegação principal">
            <a href="{{ route('inicio') }}" class="marca">{{ config('app.name') }}</a>
            <ul>
                <li>
                    <a href="{{ route('inicio') }}"
                        @if (request()->routeIs('inicio')) aria-current="page" @endif>Início</a>
                </li>
                <li>
                    <a href="{{ route('pratos.index') }}"
                        @if (request()->routeIs('pratos.*')) aria-current="page" @endif>Ementa</a>
                </li>
            </ul>
        </nav>
    </div>
</header>