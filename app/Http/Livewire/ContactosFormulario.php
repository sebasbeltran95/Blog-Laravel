<?php

namespace App\Http\Livewire;

use App\Models\Contactanos;
use Livewire\Component;
use Illuminate\Database\QueryException;


class ContactosFormulario extends Component
{
    public  $nombre_completo, $email, $mensaje, $status;

    public function crear()
    {
        try {
            $this->validate([
                'nombre_completo' => 'required|string|max:100',
                'email' => 'required|string|email',
                'mensaje' => 'required|string|max:2000 ',
            ],[
                'nombre_completo.required' => 'El campo Nombre Completo es obligatorio',
                'nombre_completo.string' => 'El campo Nombre Completo recibe solo cadena de texto',
                'nombre_completo.max' => 'El campo Nombre Completo debe contener maximo 100 caracteres',
                'email.required' => 'El campo Correo Electronico es obligatorio',
                'email.string' => 'El campo Correo Electronico recibe solo cadena de texto',
                'email.email' => 'El campo Correo Electronico le falta el @',
                'mensaje.required' => 'El campo Mensaje es obligatorio',
                'mensaje.string' => 'El campo Mensaje recibe solo cadena de texto',
                'mensaje.max' => 'El campo Mensaje debe contener maximo 2000  caracteres',
            ]);
    
            $user = new Contactanos();
            $user->nombre_completo =  $this->nombre_completo;
            $user->email =  $this->email;
            $user->mensaje =  $this->mensaje;
            $user->status =  1;
            $user->save();
            $this->reset();
            $msj = ['!Registrado!', 'Se registro el Formulario', 'success'];
            $this->emit('ok', $msj);

        } catch (QueryException $e) {

            $msj = ['!ERROR!', 'se ha presentado un error: ', $e, 'danger'];
            $this->emit('ok', $msj);

        }
    }

    public function render()
    {
        return view('livewire.contactos-formulario');
    }
}
