<div>
    <div>
        @section('title', 'Historial')
        <div class="container-fluid">
            <div class="row text-center mb-3 mt-3">
                <div class="col-md-12">
                    <h1 class="display-4">Historial</h1>
                </div>
            </div>
    
            <div class="row">
                <div class="col-md-3">
                    <table class="table table-hover table-bordered table-sm">
                        <thead>
                            <tr>
                                <th colspan="1">
                                    <div class="input-group input-group-sm">
                                        <input type="text" class="form-control" placeholder="Buscar..." wire:model="search">
                                    </div>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($this->contactanos as $cat)
                                <tr>
                                    <td>
                                        <a class="btn w-100 text-start" type="button" wire:click="cargarmensaje({{$cat}})">{{ $cat->email }}</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="1" class="text-center">No hay registros</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="btn-group-sm">
                        {{ $this->contactanos->links() }}
                    </div>
                </div>
               
                <div class="col-md-9">
                    @if ($descripcion_mensaje != null || $descripcion_mensaje != '')
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">{{ $descripcion_nombre }}</h5>
                                <p class="card-text">{{ $descripcion_mensaje }}</p>
                                <div class="d-flex justify-content-center">
                                    <div class="btn-group btn-group-sm" role="group">
                                        <button type="button" class="btn btn-sm btn-warning"
                                            wire:click="datacliente({{ $idm }})" data-bs-toggle="modal"
                                            data-bs-target="#Modaleditar"><i class="fas fa-user-edit"></i></button>
                                        <button type="submit" class="btn btn-sm btn-danger"
                                            wire:click="$emit('deletePost',{{$idm}})"><i
                                                class="fas fa-trash-alt"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="card">
                            <div class="card-body">
                                <div class="alert alert-warning text-center" role="alert">
                                    <strong>¡Ups!</strong> No hay registros disponibles.
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
    
            {{--  editar   --}}
            <div class="modal fade" id="Modaleditar" tabindex="-1" wire:ignore.self>
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Editar Estado</h4>
                        </div>
                        <div class="modal-body">
                            <div class="form-group mb-2">
                                <label>Estado</label>
                                <select class="form-select" wire:model="statusx">
                                    <option value="">Seleccione una opción...</option>
                                    <option value="2">Leido</option>
                                    <option value="1">No Leido</option>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary" wire:click="actua">Actualizar Estado</button>
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cerrar</button>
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
                        livewire.emitTo('contactanos-dashboard', 'delete', postId);
    
                        Swal.fire({
                        title: "!Eliminado!",
                        text: "Se elimino la Categoria",
                        icon: "success"
                        });
                    }
                });
            });
        </script>
    @endpush
</div>
