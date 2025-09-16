<?php

namespace App\Http\Livewire;

use App\Models\Contactanos;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\QueryException;

class ContactanosHistorial extends Component
{

    use WithPagination;
    protected $paginationTheme = 'bootstrap';
    public $idm, $descripcion_mensaje, $descripcion_nombre;
    public $nombre_completo, $email, $mensaje, $status;
    public $idx, $statusx;
    public $search  = "";

    protected $listeners = ['render', 'delete'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount()
    {
        // Verificamos si el estado del usuario es diferente de 2
        if (Auth::user()->status != 2) {

             // Usamos la sesión para almacenar el mensaje
             session()->flash('error_message', ['!ERROR!', 'Cuenta Inhabilitada', 'warning']);

            // Realizamos el logout
            Auth::logout();
           
            return redirect()->route('login'); // Redirige a la ruta de login
        }
    }


    public function getContactanosProperty()
    {

        if (Auth::user()->rol == 'Admon') {
            if ($this->search == "") {
                return Contactanos::where('status',2)->orderBy('id','DESC')->paginate(5);
            } else {
                return Contactanos::orWhere('nombre_completo', 'LIKE', '%'.$this->search.'%')
                    ->orWhere('email', 'LIKE', '%'.$this->search.'%')
                    ->orWhere('mensaje', 'LIKE', '%'.$this->search.'%')
                    ->paginate(3);
            }
        } else {
            session()->flash('error_message', ['!ERROR!', 'Cuenta Inhabilitada', 'warning']);
            Auth::logout();
            return redirect()->route('login');
        }

    }

    public function datacliente($obj)
    {
        // dd($obj);
        $data = Contactanos::find($obj);

        $this->idx = $data['id'];
        $this->statusx = $data['status'];
    }

    public function actua()
    {
        try {

            $this->validate([
                'statusx' => 'required|string|max:60',
            ],[
                'statusx.required' => 'El campo Estado es obligatorio',
                'statusx.string' => 'El campo Estado recibe solo cadena de texto',
                'statusx.max' => 'El campo Estado debe contener maximo 60 caracteres'
            ]);
    
            $data = Contactanos::find($this->idx);
            $data->status = $this->statusx;
            $data->save();
            $msj = ['!Actualizado!', 'Se actualizo la Etiqueta', 'success'];
            $this->emit('ok', $msj);

        } catch (QueryException $e) {

            $msj = ['!ERROR!', 'se ha presentado un error: ', $e, 'danger'];
            $this->emit('ok', $msj);

        }
    }

    public function cargarmensaje($obj){

        $temp = Contactanos::find($obj['id']);

        $this->idm = $temp->id;
        $this->descripcion_nombre = $temp->nombre_completo;
        $this->descripcion_mensaje = $temp->mensaje;
    }

    public function delete($post)
    {
        try { 

            Contactanos::where('id',$post)->first()->delete();

         } catch (QueryException $e) {

            $msj = ['!ERROR!', 'se ha presentado un error: ', $e, 'danger'];
            $this->emit('ok', $msj);

        }
    }

    public function render()
    {
        return view('livewire.contactanos-historial')->extends('layouts.plantilla_back')->section('contenido');
    }
}
