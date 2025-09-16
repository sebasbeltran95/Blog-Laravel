<div>
    @section('title', 'Usuarios')
    <div class="container-fluid">
        <div class="row text-center mb-3">
            <div class="col-md-12 d-flex justify-content-between align-items-center">
                <h1 class="display-4">Usuarios</h1>
                <button class="btn btn-primary rounded-circle " data-bs-toggle="modal"
                    data-bs-target="#modalCrearUsuarios">+</button>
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
                                <th class="text-center">Tipo Documento</th>
                                <th class="text-center">No Documento</th>
                                <th class="text-center">Nombre Completo</th>
                                <th class="text-center">Correo</th>
                                <th class="text-center">Rol</th>
                                <th class="text-center">Telefono</th>
                                <th class="text-center">Whatsapp</th>
                                <th class="text-center">Direccion</th>
                                <th class="text-center">Estado</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($this->usuarios as $usu)
                                <tr>
                                    <td class="text-center">{{ $usu->tipo_documento }}</td>
                                    <td class="text-center">{{ $usu->no_documento }}</td>
                                    <td class="text-center">{{ $usu->nombre_completo }}</td>
                                    <td class="text-center">{{ $usu->email }}</td>
                                    @if ($usu->rol == "Admon")
                                        <td class="text-center">Administrador</td>
                                    @else
                                        <td class="text-center">Cliente</td>
                                    @endif
                                    <td class="text-center">{{ $usu->telefono }}</td>
                                    <td class="text-center">
                                        <a href="https://wa.me/{{$usu->whatsapp}}" target="blanck"><i class="fab fa-whatsapp fa-lg" style="color: #00ea38 ;"></i></a>
                                    </td>
                                    @if ($usu->direccion != null || $usu->direccion != '')
                                        <td class="text-center">
                                            <button type="button" class="btn btn-primary" wire:click="cargar_direccion({{$usu}})" data-bs-toggle="modal" data-bs-target="#modal_direccion"><i class="fab fa-sistrix"></i></button>
                                        </td>
                                    @else
                                        <td class="text-center"></td>
                                    @endif
                                    @if ($usu->status == 2)
                                    {{--  publicado   --}}
                                    <td class="text-center"><i class="fas fa-eye"></i></td>
                                    @else
                                    {{--  No Publicado   --}}
                                    <td class="text-center"><i class="fas fa-eye-slash"></i></td>
                                @endif
                                    <td class="d-flex justify-content-center">
                                        <div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                            <button type="button" class="btn btn-sm btn-success"
                                                wire:click="cargacredenciales({{ $usu->id }})"
                                                data-bs-toggle="modal" data-bs-target="#Modalcontraseña"><i
                                                    class="fas fa-lock"></i></button>
                                            <button type="button" class="btn btn-sm btn-warning"
                                                wire:click="cargausuario({{ $usu }})" data-bs-toggle="modal"
                                                data-bs-target="#Modaleditar"><i class="fas fa-user-edit"></i></button>
                                            {{--  <button type="submit" class="btn btn-sm btn-danger"
                                                wire:click="$emit('deletePost',{{$usu->id}})"><i
                                                    class="fas fa-trash-alt"></i></button>  --}}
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
                    {{ $this->usuarios->links() }}
                </div>
            </div>
        </div>
        {{-- Modal crear Servicio --}}
        <div class="modal fade" id="modalCrearUsuarios" tabindex="-1" wire:ignore.self>
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Crear Usuarios</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="@error('nombre_completo') text-danger @enderror">Nombre Completo</label>
                                        <input type="text" class="form-control @error('nombre_completo') text-danger @enderror" wire:model="nombre_completo">
                                        <i class="text-danger">
                                            @error('nombre_completo') {{ $message }} @enderror
                                        </i>
                                    </div>
                                    <div class="form-group mb-2">
                                        <label class="@error('email') text-danger @enderror">Correo</label>
                                        <input type="email" class="form-control @error('email') text-danger @enderror" wire:model="email">
                                            <i class="text-danger">
                                                @error('email') {{ $message }} @enderror
                                            </i>
                                    </div>
                                    <div class="form-group mb-2">
                                        <label class="@error('password') text-danger @enderror">Contraseña</label>
                                        <input type="text" class="form-control @error('password') text-danger @enderror" wire:model="password">
                                            <i class="text-danger">
                                                @error('password') {{ $message }} @enderror
                                            </i>
                                    </div>
                                    <div class="form-group mb-2">
                                        <label class="@error('rol') text-danger @enderror">Rol</label>
                                        <select class="form-select @error('rol') text-danger @enderror" wire:model="rol">
                                            <option value="">Seleccione una opción...</option>
                                            <option value="Admon">Administrador</option>
                                            <option value="Client">Cliente</option>
                                        </select>
                                        <i class="text-danger">
                                            @error('rol') {{ $message }} @enderror
                                        </i>
                                    </div>
                                    <div class="form-group mb-2">
                                        <label class="@error('status') text-danger @enderror">Estado</label>
                                        <select class="form-select @error('status') text-danger @enderror" wire:model="status">
                                            <option value="">Seleccione una opción...</option>
                                            <option value="2">Activo</option>
                                            <option value="1">Inactivo</option>
                                        </select>
                                        <i class="text-danger">
                                            @error('status') {{ $message }} @enderror
                                        </i>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="@error('tipo_documento') text-danger @enderror">Tipo de Documento</label>
                                        <select class="form-select @error('tipo_documento') text-danger @enderror" wire:model="tipo_documento">
                                            <option value="">Seleccione una opción...</option>
                                            <option value="Carnet Diplomatico">Carnet Diplomatico</option>
                                            <option value="Cédula de Ciudadania">Cédula de Ciudadania</option>
                                            <option value="Cédula de Extranjería">Cédula de Extranjería</option>
                                            <option value="Tarjeta de Identidad">Tarjeta de Identidad</option>
                                            <option value="Pasaporte">Pasaporte</option>
                                            <option value="Registro Civil">Registro Civil</option>
                                        </select>
                                        <i class="text-danger">
                                            @error('tipo_documento') {{ $message }} @enderror
                                        </i>
                                    </div>
                                    <div class="form-group">
                                        <label class="@error('no_documento') text-danger @enderror">No Documento</label>
                                        <input type="text" class="form-control  @error('no_documento') text-danger @enderror" wire:model="no_documento">
                                        <i class="text-danger">
                                            @error('no_documento') {{ $message }} @enderror
                                        </i>
                                    </div>
                                    <div class="form-group">
                                        <label class="@error('telefono') text-danger @enderror">Telefono</label>
                                        <input type="text" class="form-control @error('telefono') text-danger @enderror" wire:model="telefono">
                                        <i class="text-danger">
                                            @error('telefono') {{ $message }} @enderror
                                        </i>
                                    </div>
                                    <div class="form-group">
                                        <label class="@error('whatsapp') text-danger @enderror">Whatsapp</label>
                                        <input type="text" class="form-control @error('whatsapp') text-danger @enderror" wire:model="whatsapp">
                                        <i class="text-danger">
                                            @error('whatsapp') {{ $message }} @enderror
                                        </i>
                                    </div>
                                    <div class="form-group">
                                        <label class="@error('direccion') text-danger @enderror">Direccion</label>
                                        <textarea class="form-control @error('direccion') text-danger @enderror" wire:model="direccion" rows="4"></textarea>
                                        <i class="text-danger">
                                            @error('direccion') {{ $message }} @enderror
                                        </i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary" wire:click='crear'>Registrar Usuarios</button>
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
        {{-- Fin modal crear Servicio --}}

        {{--  editar   --}}
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="modal fade" id="Modaleditar" tabindex="-1" wire:ignore.self>
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="modal-title">Editar Usuario</h4>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="container-fluid">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Nombre Completo</label>
                                                    <input type="text" class="form-control" wire:model="nombre_completox">
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label class="@error('email') text-danger @enderror">Correo</label>
                                                    <input type="email" class="form-control" wire:model="emailx">
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label>Rol</label>
                                                    <select class="form-select" wire:model="rolx">
                                                        <option value="">Seleccione una opción...</option>
                                                        <option value="Admon">Administrador</option>
                                                        <option value="Client">Cliente</option>
                                                    </select>
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label>Estado</label>
                                                    <select class="form-select" wire:model="statusx">
                                                        <option value="">Seleccione una opción...</option>
                                                        <option value="2">Activo</option>
                                                        <option value="1">Inactivo</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Tipo de Documento</label>
                                                    <select class="form-select" wire:model="tipo_documentox">
                                                        <option value="">Seleccione una opción...</option>
                                                        <option value="Carnet Diplomatico">Carnet Diplomatico</option>
                                                        <option value="Cédula de Ciudadania">Cédula de Ciudadania</option>
                                                        <option value="Cédula de Extranjería">Cédula de Extranjería</option>
                                                        <option value="Tarjeta de Identidad">Tarjeta de Identidad</option>
                                                        <option value="Pasaporte">Pasaporte</option>
                                                        <option value="Registro Civil">Registro Civil</option>
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label>No Documento</label>
                                                    <input type="text" class="form-control" wire:model="no_documentox">
                                                </div>
                                                <div class="form-group">
                                                    <label>Telefono</label>
                                                    <input type="text" class="form-control" wire:model="telefonox">
                                                </div>
                                                <div class="form-group">
                                                    <label>Whatsapp</label>
                                                    <input type="text" class="form-control" wire:model="whatsappx">
                                                </div>
                                                <div class="form-group">
                                                    <label>Direccion</label>
                                                    <textarea class="form-control" wire:model="direccionx" rows="4"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary" wire:click="actua">Editar
                                        Usuario</button>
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

        {{--  contraseña   --}}
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="modal fade" id="Modalcontraseña" tabindex="-1" wire:ignore.self>
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="modal-title">Editar Contraseña</h4>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Contraseña</label>
                                        <input type="text" class="form-control" wire:model="passwordy">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary" wire:click="actuacredenciales({{ $usu->id }})">Editar Contraseña</button>
                                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cerrar</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{--  contraseña   --}}

        {{--  modal Direccion   --}}
        <div class="modal fade" id="modal_direccion" tabindex="-1" wire:ignore.self>
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fs-5">Direccion</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p style="text-align: justify" >{{$descripcion_direccion}}</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div> 
        {{--  modal Direccion   --}}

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
                    livewire.emitTo('usuarios', 'delete', postId);

                    Swal.fire({
                    title: "!Eliminado!",
                    text: "Se elimino el Usuario",
                    icon: "success"
                    });
                }
            });
        });
    </script>
@endpush
