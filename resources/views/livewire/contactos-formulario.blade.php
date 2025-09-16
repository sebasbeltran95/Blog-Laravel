<div>
    <div class="card">
        <h3 class="text-center pt-3">Formulario de Contacto</h3>
        <div class="card-body">
            <div class="form-group">
                <label class="@error('nombre_completo') text-danger @enderror">Nombre Completo</label>
                <input type="text" class="form-control @error('nombre_completo') text-danger @enderror" wire:model="nombre_completo">
                <i class="text-danger">
                    @error('nombre_completo') {{ $message }} @enderror
                </i>
            </div>
            <div class="form-group">
                <label class="@error('email') text-danger @enderror">Correo Electronico</label>
                <input type="text" class="form-control @error('email') text-danger @enderror" wire:model="email">
                <i class="text-danger">
                    @error('email') {{ $message }} @enderror
                </i>
            </div>
            <div class="form-group mb-3">
                <label class="@error('mensaje') text-danger @enderror">Mensaje</label>
                <textarea class="form-control @error('mensaje') text-danger @enderror" wire:model="mensaje" rows="4"></textarea>
                <i class="text-danger">@error('mensaje') {{ $message }} @enderror</i>
            </div>
            <button type="submit" class="btn btn-primary w-100" wire:click='crear'>Enviar Mensaje</button>
        </div>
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
</script>
@endpush
