<?php

namespace App\Http\Livewire;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Auth;

class Usuarios extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';
    public $nombre_completo, $email, $password, $rol, $status, $tipo_documento, $no_documento;
    public $telefono, $whatsapp, $direccion, $descripcion_direccion;
    public $idd, $idy, $passwordy, $idx, $nombre_completox, $emailx, $passwordx, $rolx;
    public $statusx, $tipo_documentox, $no_documentox, $telefonox, $whatsappx, $direccionx;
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

    public function getUsuariosProperty()
    {
        if($this->search == ""){
            return User::orderBy('id','DESC')->paginate(5);
        } else {
            return User::
            orWhere('nombre_completo', 'LIKE', '%'.$this->search.'%')
            ->orWhere('email', 'LIKE', '%'.$this->search.'%')
            ->paginate(3);
        }
    }

    public function crear()
    {
        try {  

            $this->validate([
                'nombre_completo' => 'required|string|max:100',
                'email' => 'required|string|email',
                'password' => 'required|string|min:6',
                'rol' => 'required|string',
                'status' => 'required|numeric',
                'tipo_documento' => 'required|string',
                'no_documento' => 'required|numeric',
                'telefono' => 'required|string',
                'whatsapp' => 'required|string',
                'direccion' => 'required|string|max:100',
            ],[
                'nombre_completo.required' => 'El campo Nombre Completo es obligatorio',
                'nombre_completo.string' => 'El campo Nombre Completo recibe solo cadena de texto',
                'nombre_completo.max' => 'El campo Nombre Completo debe contener maximo 100 caracteres',
                'email.required' => 'El campo Email es obligatorio',
                'email.string' => 'El campo Email recibe solo cadena de texto',
                'email.email' => 'El campo Email le falta el @',
                'password.required' => 'El campo Password es obligatorio',
                'password.string' => 'El campo Password recibe solo cadena de texto',
                'rol.required' => 'El campo Rol es obligatorio',
                'rol.string' => 'El campo Rol recibe solo cadena de texto',
                'status.required' => 'El campo Estado es obligatorio',
                'status.numeric' => 'El campo Estado recibe solo numeros enteros',
                'tipo_documento.required' => 'El campo Tipo de Documento es obligatorio',
                'tipo_documento.string' => 'El campo Tipo de Documento recibe solo cadena de texto',
                'no_documento.required' => 'El campo No Documento es obligatorio',
                'no_documento.string' => 'El campo No Documento recibe solo cadena de texto',
                'telefono.required' => 'El campo Telefono es obligatorio',
                'telefono.string' => 'El campo Telefono recibe solo cadena de texto',
                'whatsapp.required' => 'El campo Whatsapp es obligatorio',
                'whatsapp.string' => 'El campo Whatsapp recibe solo cadena de texto',
                'direccion.required' => 'El campo Direccion es obligatorio',
                'direccion.string' => 'El campo Direccion recibe solo cadena de texto',
                'direccion.max' => 'El campo Nombre Posts debe contener maximo 100 caracteres',
            ]);

            $user = new User();
            $user->nombre_completo =  $this->nombre_completo;
            $user->email =  $this->email;
            $user->password = Hash::make($this->password);
            $user->rol = $this->rol;
            $user->status = $this->status;
            $user->tipo_documento = $this->tipo_documento;
            $user->no_documento = $this->no_documento;
            $user->telefono = $this->telefono;
            $user->whatsapp = $this->whatsapp;
            $user->direccion = $this->direccion;
            $user->save();
            $this->reset();
            $msj = ['!Registrado!', 'Se registro el Usuario', 'success'];
            $this->emit('ok', $msj);

          } catch (QueryException $e) {

            $msj = ['!ERROR!', 'se ha presentado un error: ', $e, 'danger'];
            $this->emit('ok', $msj);

        }
    }

    public function cargausuario($obj)
    {
        $this->idx =  $obj['id'];
        $this->nombre_completox =  $obj['nombre_completo'];
        $this->emailx =  $obj['email'];
        $this->rolx = $obj['rol'];
        $this->statusx = $obj['status'];
        $this->tipo_documentox = $obj['tipo_documento'];
        $this->no_documentox = $obj['no_documento'];
        $this->telefonox = $obj['telefono'];
        $this->whatsappx = $obj['whatsapp'];
        $this->direccionx = $obj['direccion'];
    }

    public function actua()
    {
        try { 

            $data = User::find($this->idx);
            $data->nombre_completo = $this->nombre_completox;
            $data->email = $this->emailx;
            $data->rol = $this->rolx;
            $data->status = $this->statusx;
            $data->tipo_documento = $this->tipo_documentox;
            $data->no_documento = $this->no_documentox;
            $data->telefono = $this->telefonox;
            $data->whatsapp = $this->whatsappx;
            $data->direccion = $this->direccionx;
    
            $data->save();
            $msj = ['!Actualizado!', 'Se actualizo el Usuario', 'success'];
            $this->emit('ok', $msj);

          } catch (QueryException $e) {

            $msj = ['!ERROR!', 'se ha presentado un error: ', $e, 'danger'];
            $this->emit('ok', $msj);

        }
    }

    public function cargacredenciales($obj)
    {
        $this->idy = $obj;
    }
    public function cargar_direccion($obj){

        $temp = User::find($obj['id']);

        $this->idd = $temp->id;
        $this->descripcion_direccion = $temp->direccion;
    }

    public function actuacredenciales()
    {
        try {  

            $data = User::find($this->idy);
            if($this->passwordy != null){
                $data->password = Hash::make($this->passwordy);
                $data->save();
            }
            $this->reset();
            $msj = ['!Actualizado!', 'Se actualizaron las credenciales', 'success'];
            $this->emit('ok', $msj);

          } catch (QueryException $e) {

            $msj = ['!ERROR!', 'se ha presentado un error: ', $e, 'danger'];
            $this->emit('ok', $msj);

        }
    }

    // public function delete($post)
    // {
    //     try {  

    //         User::where('id',$post)->first()->delete();

    //       } catch (QueryException $e) {

    //         $msj = ['!ERROR!', 'se ha presentado un error: ', $e, 'danger'];
    //         $this->emit('ok', $msj);

    //     }
    // }

    public function render()
    {
        return view('livewire.usuarios')->extends('layouts.plantilla_back')->section('contenido');
    }
}
