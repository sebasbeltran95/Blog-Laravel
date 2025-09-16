<div>
    <div class="container-fluid mt-5 mb-5">
        @if (Auth()->user())
            <div class="row card">
                <div class="col-md-12 card-body">
                    <div class="form-group">
                        <textarea class="form-control @error('mensaje') text-danger @enderror" wire:model="mensaje" rows="4" placeholder="Agrega un comentario"></textarea>
                        <i class="text-danger">
                            @error('mensaje') {{ $message }} @enderror
                        </i>
                    </div>
                    <div class="d-flex justify-content-end mt-3">
                        <button type="button" class="btn btn-primary"
                        wire:click="crearComentario({{ $postId }})">Comentar</button>
                    </div>
                </div>
            </div>
        @else
            <div class="row card">
                <div class="col-md-12 card-body">
                    <div class="form-group">
                        <textarea class="form-control @error('mensaje') text-danger @enderror" wire:model="mensaje" rows="4" placeholder="Agrega un comentario"></textarea>
                        <i class="text-danger">
                            @error('mensaje') {{ $message }} @enderror
                        </i>
                    </div>
                    <div class="d-flex justify-content-end mt-3">
                        <button type="button" class="btn btn-primary"
                        wire:click="mensaje">Comentar</button>
                    </div>
                </div>
            </div>
        @endif
        <div class="row mt-5">
            @forelse ($this->comment as $cat)
            <div class="col-md-12 mb-3">
                <div class="card border-secondary shadow-sm">
                    <div class="card-body position-relative">
                        <div class="position-absolute top-0 end-0">
                            @if( Auth()->check())
                                <livewire:likes :id="$cat->id" />
                            @endif
                        </div>
                        <h5 class="card-title text-start">{{ $autor::find($cat->user_id)->nombre_completo}}</h5>
                        <h6 class="card-title text-start">{{ $cat->created_at->format('d/m/Y') }}</h6>
                        @if(strlen($cat->mensaje) > 100)
                            <p class="card-text" style="text-align: justify">
                                <span class="comment-text" id="comment-text-{{ $cat->id }}">
                                    {{ Str::limit($cat->mensaje, 100) }}
                                </span>
                                <span class="comment-more" id="comment-more-{{ $cat->id }}" style="display:none;">
                                    {{ Str::substr($cat->mensaje, 100) }}
                                </span>
                            </p>
                            
                            <button class="btn btn-link" onclick="toggleText({{ $cat->id }})" id="toggle-button-{{ $cat->id }}">
                                Ver más 
                            </button>
                        @else 
                            <p class="card-text" style="text-align: justify">
                                {{ $cat->mensaje }}
                            </p>
                        @endif

                        @if (Auth()->user() && Auth()->user()->id == $cat->user_id)
                            <div class="d-flex justify-content-end mb-2">
                                <div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                    <button type="button" class="btn btn-sm btn-warning mx-2"
                                        wire:click="datacliente({{ $cat }})" data-bs-toggle="modal"
                                        data-bs-target="#Modaleditar"><i class="fas fa-user-edit"></i></button>
                                    <button type="submit" class="btn btn-sm btn-danger"
                                        wire:click="$emit('deletePost',{{$cat->id}})"><i
                                            class="fas fa-trash-alt"></i></button>
                                </div>
                            </div>
                            <div class="accordion" id="accordionExample">
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                      <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne{{$cat->id}}" aria-expanded="true" aria-controls="collapseOne">
                                        Responder
                                      </button>
                                    </h2>
                                    <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <div class="form-group">
                                                <textarea class="form-control @error('mensaje2') text-danger @enderror" wire:model="mensaje2" rows="4" placeholder="Agrega un comentario"></textarea>
                                                <i class="text-danger">
                                                    @error('mensaje2') {{ $message }} @enderror
                                                </i>
                                            </div>
                                            <div class="d-flex justify-content-end mt-3">
                                                <button type="button" class="btn btn-primary"
                                                wire:click="crearSubComentario1({{ $cat->id }})">Comentar</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if (Auth()->user() && Auth()->user()->id != $cat->user_id)
                            <div class="accordion" id="accordionExample">
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                      <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne{{$cat->id}}" aria-expanded="true" aria-controls="collapseOne">
                                        Responder
                                      </button>
                                    </h2>
                                    <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <div class="form-group">
                                                <textarea class="form-control @error('mensaje1') text-danger @enderror" wire:model="mensaje1" rows="4" placeholder="Agrega un comentario"></textarea>
                                                <i class="text-danger">
                                                    @error('mensaje1') {{ $message }} @enderror
                                                </i>
                                            </div>
                                            <div class="d-flex justify-content-end mt-3">
                                                <button type="button" class="btn btn-primary"
                                                wire:click="crearSubComentario({{ $cat->id }})">Comentar</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                        
                        @php
                            $res = $subComentarios->where('comment_id',$cat->id);
                        @endphp

                        @if ($res->count() > 0)
                            <div class="mt-3">
                                {{--  <h6>Subcomentarios:</h6>  --}}
                                @foreach ($res as $subCat)
                                    <div class="card border-secondary shadow-sm mt-2">
                                        <div class="card-body position-relative">
                                            <div class="position-absolute top-0 end-0">
                                                @if( Auth()->check())
                                                    <livewire:likes :id="$subCat->id" />
                                                @endif
                                            </div>
                                            <h5 class="card-title text-start">{{ $autor::find($subCat->user_id)->nombre_completo }}</h5>
                                            <h6 class="card-title text-start">{{ $subCat->created_at->format('d/m/Y') }}</h6>
                                            @if (strlen($subCat->mensaje) > 100)
                                                <p class="card-text" style="text-align: justify">
                                                    <span class="comment-text" id="comment-text-{{ $subCat->id }}">
                                                        {{ Str::limit($subCat->mensaje, 100) }}
                                                    </span>
                                                    <span class="comment-more" id="comment-more-{{ $subCat->id }}" style="display:none;">
                                                        {{ Str::substr($subCat->mensaje, 100) }}
                                                    </span>
                                                </p>
                                                
                                                <button class="btn btn-link" onclick="toggleText({{ $subCat->id }})" id="toggle-button-{{ $subCat->id }}">
                                                    Ver más 
                                                </button>
                                            @else 
                                                <p class="card-text" style="text-align: justify">
                                                    {{ $subCat->mensaje }}
                                                </p>
                                            @endif
                                        </div>
                                        @if (Auth()->user() && Auth()->user()->id == $subCat->user_id)
                                            <div class="d-flex justify-content-end mb-2">
                                                <div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                                    <button type="button" class="btn btn-sm btn-warning mx-2"
                                                        wire:click="datacliente({{ $subCat }})" data-bs-toggle="modal"
                                                        data-bs-target="#Modaleditar"><i class="fas fa-user-edit"></i></button>
                                                    <button type="submit" class="btn btn-sm btn-danger"
                                                        wire:click="$emit('deletePost',{{$subCat->id}})"><i
                                                            class="fas fa-trash-alt"></i></button>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @endif
                        {{--  <!-- Mostrar subcomentarios -->  --}}

                    </div>
                </div>
            </div>
            @empty
            <div class="mb-5">
                <div class="alert alert-warning text-center" role="alert">
                    <strong>¡Ups!</strong> No hay comentarios disponibles.
                </div>
            </div>
            @endforelse
        </div>
    </div>
        {{--  editar   --}}
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="modal fade" id="Modaleditar" tabindex="-1" wire:ignore.self>
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="modal-title">Editar Comentario</h4>
                                </div>
                                <div class="modal-body">
                                    <div class="container-fluid">
                                        <div class="row">
                                            <div class="form-group mb-2">
                                                <label>Resumen</label>
                                                <textarea class="form-control @error('mensajex') text-danger @enderror" wire:model="mensajex" rows="4"></textarea>
                                                <i class="text-danger">
                                                    @error('mensajex') {{ $message }} @enderror
                                                </i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary" wire:click="actua">Editar
                                        Comentario</button>
                                    <button type="button" class="btn btn-danger"
                                        data-bs-dismiss="modal">Cerrar</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{--  editar   --}}
</div>
@push('js')
<script>
    function toggleText(commentId) {
        const moreText = document.getElementById(`comment-more-${commentId}`);
        const moreButton = document.getElementById(`toggle-button-${commentId}`);
        
        if (moreText.style.display === "none") {
            moreText.style.display = "inline";
            moreButton.textContent = "Ver menos"; // Cambia el texto del botón
        } else {
            moreText.style.display = "none";
            moreButton.textContent = "Ver más"; // Cambia el texto del botón
        }
    }

    Livewire.on('ok', msj =>{
        Swal.fire(
            msj[0],
            msj[1],
            msj[2],
        )
    });

    livewire.on('deletePost', postId => {
        Swal.fire({
            title: "¿Estas Seguro?",
            text: "¿Desea Eliminar este registro?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "SI"
        }).then((result) => {
            if (result.isConfirmed) {
                livewire.emitTo('comentarios', 'delete', postId);

                Swal.fire({
                title: "!Eliminado!",
                text: "Se elimino la Categoria",
                icon: "success"
                });
            }
        });
    });
    Livewire.on('actualizarcomponente', postId => {
        setTimeout(() => {
            window.location.reload();
        }, 2000);
    });
</script>
@endpush