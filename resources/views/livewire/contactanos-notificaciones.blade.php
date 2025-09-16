<div>
    @if ($contar > 0)
        <li class="nav-item bg-danger">
            <a class="nav-link text-white"
                href="{{ route('contactanosDashboard') }}">
                <i class="fas fa-inbox"></i>
                Bandeja de Entrada {{$contar}}
            </a>
        </li>
    @else
        <li class="nav-item">
            <a class="nav-link @if (Request::is('contactanosDashboard')) active @endif"
                href="{{ route('contactanosDashboard') }}">
                <i class="fas fa-inbox"></i>
                Bandeja de Entrada {{$contar}}
            </a>
        </li>
    @endif
</div>
