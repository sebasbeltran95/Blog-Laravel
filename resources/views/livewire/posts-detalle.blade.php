<div>
    @section('title', 'BlogDetalle')
    <div class="container-fluid">
        <div class="row mt-3">
            <div class="col-md-12">
                <h1 class="text-center" style="color: gray;">
                    {{ $posts->name }}
                </h1>
            </div>
        </div>
        <div class="row mt-3 mb-5">
            {{--  contenido principal   --}}
            <div class="col-md-8">
                <img src="{{ asset($posts->imagen) }}" class="img-fluid" style="width: 100%; height: auto; border-radius: 15px;" alt=" {{ $posts->name }}">
                <p class="mt-3" style="color: gray; text-align: justify;">
                    {{ $posts->body }}
                </p>
                @livewire('comentarios', ['postId' => $posts->id])
            </div>
            {{--  contenido relacionado   --}}
            <div class="col-md-4">
                @forelse ($this->Blogdetalle as $cat)
                <div class="col-md-12 mb-3 d-flex justify-content-center">
                    <div class="card" style="width: 25rem;">
                        @if ($cat->imagen)
                            <img src="{{ asset($cat->imagen) }}" class="card-img-top img-fluid" width="40%" alt="{{ $cat->name }}">
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ $cat->name }}</h5>
                            <p style="text-align: justify">{{ $cat->extract }}....</p>
                            <a href="{{ route('PostsDetalle',$cat->slug) }}" class="btn btn-primary">LEER MAS</a>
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
                {{ $this->Blogdetalle->links() }}
            </div>
        </div>
    </div>
</div>
