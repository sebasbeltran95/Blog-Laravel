<div>
    <ul class="dropdown-menu">
        @foreach ($categorias as $categoria)
            <li><a class="dropdown-item" href="{{ route('PostsCategorias', $categoria->slug) }}">{{ $categoria->name }}</a></li>
        @endforeach
    </ul>
</div>
