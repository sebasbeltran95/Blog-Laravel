<div>
    @section('title', 'Tecnologia')
    <div class="container-fluid p-0">
        <div class="row m-0">
            <div class="col-md-12 p-0">
                <img src="{{ asset('img/tecnologia.webp') }}" class="img-fluid w-100" alt="Blog Image" />
            </div>
        </div>
    </div>
    <div class="container-fluid mt-5">
        <div class="row mb-3">
            <div class="col-md-12">
                <h1 class="text-center">
                    Categoria: {{ strtoupper($this->category->name) }}
                </h1>
            </div>
        </div>
        <div class="row">
            @forelse ($this->tecnologia as $cat)
            <div class="col-md-12 mb-3">
                <div class="card border-secondary shadow-sm">
                    <div class="d-flex justify-content-center pt-5">
                        <img src="{{ asset('img/ejemplo.png') }}" class="card-img-top img-fluid" 
                             style="width: 50%; height: auto; border-radius: 15px;" alt="...">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title text-center">{{ $cat->name }}</h5>
                        <p class="card-text" style="text-align: justify">{{ $cat->extract }}....</p>
                        <a href="{{ route('PostsDetalle', $cat->slug) }}" class="btn btn-primary">LEER MAS</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="mb-5">
                <div class="alert alert-warning text-center" role="alert">
                    <strong>¡Ups!</strong> No hay registros disponibles.
                </div>
            </div>
            @endforelse
        </div>
        {{ $this->tecnologia->links() }}
    </div>
</div>
