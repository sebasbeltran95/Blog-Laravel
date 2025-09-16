<div>
    @section('title', 'Blog')
    <div class="container-fluid p-0">
        <div class="row m-0">
            <div class="col-md-12 p-0">
                <img src="{{ asset('img/blog.png') }}" class="w-100 img-fluid" alt="Blog Image" />
            </div>
        </div>
    </div>
    <div class="container-fluid mt-5 mb-5">
        <div class="row">
            <div  class=" col-md-8">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-12 d-flex justify-center">
                            <div class="form-group mb-2 me-2">
                                <select class="form-select" wire:model="categoriax">
                                    <option value="">Seleccione una categoria...</option>
                                    @foreach ($categoria as $cate)
                                        <option value="{{$cate->id}}">{{ $cate->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="input-group  mb-3">
                                <input type="text" class="form-control"
                                placeholder="Buscar..."
                                wire:model="search">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        @forelse ($this->blog as $cat)
                            <div class="col-md-12 mb-3">
                                <div class="card border-secondary shadow-sm">
                                    @if ($cat->imagen)
                                        <div class="d-flex justify-content-center pt-5">
                                            <img src="{{ asset($cat->imagen) }}" class="card-img-top img-fluid" 
                                                style="width: 50%; height: auto; border-radius: 15px;" alt="{{ $cat->name }}">
                                        </div>
                                    @endif
                                    <div class="card-body">
                                        <h5 class="card-title text-center">{{ $cat->name }}</h5>
                                        <p class="card-text" style="text-align: justify">{{ $cat->extract }}....</p>
                                        <a href="{{ route('PostsDetalle', $cat->slug) }}" class="mx-2">LEER MAS</a>
                                        <i class="fas fa-comment"></i>{{ $cat->comments_count }}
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
                    {{ $this->blog->links() }}
                </div>
            </div>
            <div class="col-md-4">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-12">
                            <h2 class="text-center">Artículos populares</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
