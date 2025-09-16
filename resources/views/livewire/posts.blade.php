<div>
    @section('title', 'Posts')
    <div class="container-fluid">
        <div class="row text-center mb-3">
            <div class="col-md-12 d-flex justify-content-between align-items-center">
                <h1 class="display-4">Posts</h1>
                <button class="btn btn-primary rounded-circle " data-bs-toggle="modal"
                    data-bs-target="#modalCrearSlug">+</button>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered table-sm">
                        <thead>
                            <th colspan="10">
                                <div class="input-group input-group-sm">
                                    <input type="text" class="form-control"
                                    placeholder="Buscar..."
                                    wire:model="search">
                                </div>
                            </th>
                            <tr>
                                <th class="text-center">Nombre</th>
                                <th class="text-center">URL</th>
                                <th class="text-center">Resumen</th>
                                <th class="text-center">Cuerpo del Post</th>
                                <th class="text-center">Publicado</th>
                                <th class="text-center">categoria</th>
                                <th class="text-center">Autor</th>
                                <th class="text-center">Imagen</th>
                                <th class="text-center">Fecha de Publicacion</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($this->posts as $cat)
                                <tr>
                                    <td class="text-center">{{ $cat->name }}</td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-primary" wire:click="cargarURL({{$cat}})" data-bs-toggle="modal" data-bs-target="#URL"><i class="fab fa-sistrix"></i></button>
                                    </td>
                                    @if ($cat->extract != null || $cat->extract != '')
                                        <td class="text-center">
                                            <button type="button" class="btn btn-primary" wire:click="cargarextract({{$cat}})" data-bs-toggle="modal" data-bs-target="#extract"><i class="fab fa-sistrix"></i></button>
                                        </td>
                                    @else
                                        <td class="text-center"></td>
                                    @endif
                                    @if ($cat->body != null || $cat->body != '')
                                        <td class="text-center">
                                            <button type="button" class="btn btn-primary" wire:click="cargarbody({{$cat}})" data-bs-toggle="modal" data-bs-target="#body"><i class="fab fa-sistrix"></i></button>
                                        </td>
                                    @else
                                        <td class="text-center"></td>
                                    @endif
                                    @if ($cat->status == 2)
                                        {{--  publicado   --}}
                                        <td class="text-center"><i class="fas fa-eye"></i></td>
                                    @else
                                         {{--  No Publicado   --}}
                                         <td class="text-center"><i class="fas fa-eye-slash"></i></td>
                                    @endif
                                    @if ($cat->category_id != null || $cat->category_id != '')
                                        <td class="text-center">{{ $categoryy::find($cat->category_id)->name}}</td>
                                    @else
                                        <td class="text-center"></td>
                                    @endif
                                    @if ($cat->user_id != null || $cat->user_id != '')
                                        <td class="text-center">{{ $usuario::find($cat->user_id)->nombre_completo}}</td>
                                    @else
                                        <td class="text-center"></td>
                                    @endif
                                    @if ($cat->imagen)
                                        <td class="text-center">
                                            <img id="picture" src="{{ asset($cat->imagen) }}" alt="avatar" class="img-fluid" width="150px" height="150px">
                                        </td>
                                    @else
                                        <td class="text-center">
                                            <img id="picture" src="{{ asset('img/perfil_blanco.png') }}" alt="avatar" class="rounded-circle img-fluid" width="100px" height="100px">
                                        </td>
                                    @endif
                                    <td class="text-center">{{ $cat->created_at }}</td>ss
                                    <td class="d-flex justify-content-center">
                                        <div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                            <button type="button" class="btn btn-sm btn-warning"
                                                wire:click="datacliente({{ $cat }})" data-bs-toggle="modal"
                                                data-bs-target="#Modaleditar"><i class="fas fa-user-edit"></i></button>
                                            <button type="submit" class="btn btn-sm btn-danger"
                                                wire:click="$emit('deletePost',{{$cat->id}})"><i
                                                    class="fas fa-trash-alt"></i></button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center">No hay registros</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    {{ $this->posts->links() }}
                </div>
            </div>
        </div>

        {{-- Modal crear post --}}
        <div class="modal fade" id="modalCrearSlug" tabindex="-1" wire:ignore.self>
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Crear Posts</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="@error('name') text-danger @enderror">Nombre Posts</label>
                                        <input type="text" class="form-control @error('name') text-danger @enderror" wire:model="name">
                                        <i class="text-danger">
                                            @error('name') {{ $message }} @enderror
                                        </i>
                                    </div>
                                    <div class="form-group mb-2">
                                        <label class="@error('extract') text-danger @enderror">Resumen</label>
                                        <textarea class="form-control @error('extract') text-danger @enderror" wire:model="extract" rows="4"></textarea>
                                            <i class="text-danger">
                                                @error('extract') {{ $message }} @enderror
                                            </i>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="@error('category_id') text-danger @enderror">Categoria</label>
                                        <select class="form-select @error('category_id') text-danger @enderror" wire:model="category_id">
                                            <option value="">Seleccione una opción...</option>
                                            @foreach ($category as $cate)
                                                <option value="{{$cate->id}}">{{ $cate->name }}</option>
                                            @endforeach
                                        </select>
                                        <i class="text-danger">
                                            @error('category_id') {{ $message }} @enderror
                                        </i>
                                    </div>
                                    <div class="form-group mb-2">
                                        <label class="@error('body') text-danger @enderror">Body</label>
                                        <textarea class="form-control @error('body') text-danger @enderror" wire:model="body" rows="4"></textarea>
                                        <i class="text-danger">@error('body') {{ $message }} @enderror</i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary" wire:click='crear'>Registrar Posts</button>
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
        {{-- Fin modal crear post --}}

        {{--  modal Resumen   --}}
        <div class="modal fade" id="extract" tabindex="-1" wire:ignore.self>
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fs-5">Resumen</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p style="text-align: justify" >{{$descripcion_extract}}</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div> 
        {{--  modal Resumen   --}}

        {{--  modal URL   --}}
        <div class="modal fade" id="URL" tabindex="-1" wire:ignore.self>
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fs-5">URL</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p style="text-align: justify" >http://127.0.0.1:8000/PostsDetalle/{{$descripcion_url}}</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div> 
        {{--  modal URL   --}}

        {{--  modal body o cuerpo del post   --}}
        <div class="modal fade" id="body" tabindex="-1" wire:ignore.self>
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fs-5">Cuerpo del Post</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p style="text-align: justify" >{{$descripcion}}</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div> 
        {{--  modal body o cuerpo del post   --}}

        {{--  editar   --}}
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="modal fade" id="Modaleditar" tabindex="-1" wire:ignore.self>
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="modal-title">Editar Posts</h4>
                                </div>
                                <div class="modal-body">
                                    <div class="container-fluid">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="@error('namex') text-danger @enderror">Nombre Posts</label>
                                                    <input type="text" class="form-control @error('namex') text-danger @enderror" wire:model="namex">
                                                    <i class="text-danger">
                                                        @error('namex') {{ $message }} @enderror
                                                    </i>
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label class="@error('extractx') text-danger @enderror">Resumen</label>
                                                    <textarea class="form-control @error('extractx') text-danger @enderror" wire:model="extractx" rows="4"></textarea>
                                                    <i class="text-danger">
                                                        @error('extractx') {{ $message }} @enderror
                                                    </i>
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label class="@error('statusx') text-danger @enderror">Publicado</label>
                                                    <select class="form-select  @error('statusx') text-danger @enderror" wire:model="statusx">
                                                        <option value="">Seleccione una opción...</option>
                                                        <option value="2">Publicado</option>
                                                        <option value="1">No Publicado</option>
                                                    </select>
                                                    <i class="text-danger">
                                                        @error('statusx') {{ $message }} @enderror
                                                    </i>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mb-2">
                                                    <label class="@error('bodyx') text-danger @enderror">Body</label>
                                                    <textarea class="form-control @error('bodyx') text-danger @enderror" wire:model="bodyx" rows="4"></textarea>
                                                    <i class="text-danger">
                                                        @error('bodyx') {{ $message }} @enderror
                                                    </i>
                                                </div>
                                                <div class="form-group">
                                                    <label class="@error('category_idx') text-danger @enderror">Categoria</label>
                                                    <select class="form-select @error('category_idx') text-danger @enderror" wire:model="category_idx">
                                                        <option value="">Seleccione una opción...</option>
                                                        @foreach ($category as $cate)
                                                            <option value="{{$cate->id}}">{{ $cate->name }}</option>
                                                        @endforeach
                                                    </select>
                                                    <i class="text-danger">
                                                        @error('category_idx') {{ $message }} @enderror
                                                    </i>
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label>Imagen</label>
                                                    <input type="file" id="file" class="form-control" accept="image/*" wire:model="imagenx" onchange="cambiarImagen(event)">
                                                </div>
                                            </div>
                                            @if ($imagenx != null)
                                                <div class="my-4">
                                                    <img id="picture" src="{{ $imagenx->temporaryUrl() }}" alt="avatar" class="img-fluid" width="150px" height="150px">
                                                </div>
                                            @else
                                                <div class="my-4">
                                                    <img id="picture" src="{{ asset('img/perfil_blanco.png') }}" alt="avatar" class="rounded-circle img-fluid" width="100px" height="100px">
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary" wire:click="actua">Editar
                                        Posts</button>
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
</div>
@push('js')
    <script>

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
                    livewire.emitTo('posts', 'delete', postId);

                    Swal.fire({
                    title: "!Eliminado!",
                    text: "Se elimino la Categoria",
                    icon: "success"
                    });
                }
            });
        });

        document.getElementById("file").addEventListener('change', cambiarImagen);

        function cambiarImagen(event){
            var file = event.target.files[0];
            var reader = new FileReader();
            reader.onload= (event)=>{
                document.getElementById("picture").setAttribute('src', event.target.result)
            };
            reader.readAsDataURL(file);
        };
    </script>
@endpush