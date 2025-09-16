<?php

namespace App\Http\Livewire;

use App\Models\User;
use Illuminate\Database\QueryException;
use Livewire\Component;
use Illuminate\Support\Facades\Hash;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Imagick\Driver;
use Illuminate\Support\Str;
use Throwable;

class Perfil extends Component
{
    use WithFileUploads;
    public $idu, $idperfil,$passwordy,$fotox = null, $perfil;
    public $idy,$idx,$tipo_documento,$no_documento, $nombre_completo, $telefono, $whatsapp,$direccion,$email;
    protected $listeners = ['render', 'delete'];

    public function mount(){
        // Verificamos si el estado del usuario es diferente de 2
        if (Auth::user()->status != 2) {

            // Usamos la sesión para almacenar el mensaje
            session()->flash('error_message', ['!ERROR!', 'Cuenta Inhabilitada', 'warning']);

           // Realizamos el logout
           Auth::logout();
          
           return redirect()->route('login'); // Redirige a la ruta de login
       }

        $this->perfil = User::where('id', Auth()->user()->id)->first();

        $this->idx = $this->perfil->id;
        $this->tipo_documento = $this->perfil->tipo_documento;
        $this->no_documento = $this->perfil->no_documento;
        $this->nombre_completo = $this->perfil->nombre_completo;
        $this->telefono = $this->perfil->telefono;
        $this->whatsapp = $this->perfil->whatsapp;
        $this->direccion = $this->perfil->direccion;
        $this->email = $this->perfil->email;
    }

    public function actualizar()
    {
        try {
            $this->validate([
                 'fotox' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'
            ],[
                'fotox.image' => 'El archivo debe ser una imagen válida (JPG, PNG, JPEG, WebP).',
                'fotox.mimes' => 'Solo se permiten imágenes con las extensiones JPG, PNG, JPEG o WebP.',
                'fotox.max' => 'La imagen no debe superar los 2MB de tamaño.',
            ]);


            $cliente = User::find($this->idx);
            $cliente->tipo_documento = $this->tipo_documento;
            $cliente->no_documento = $this->no_documento;
            $cliente->nombre_completo = $this->nombre_completo;
            $cliente->telefono = $this->telefono;
            $cliente->whatsapp = $this->whatsapp;
            $cliente->direccion = $this->direccion;
            $cliente->email = $this->email;

            if($this->fotox){
                $radomName = Str::random(10);
                $manager = new ImageManager(new Driver());
                $image = $manager->read($this->fotox)->toWebp(60)->save('fotos/'.$radomName.'.webp');
                if($cliente->foto){
                    unlink($cliente->foto);
                }
                $cliente->foto = 'fotos/'.$radomName.'.webp';
            }

            $cliente->save();
            $this->reset(['fotox']);
            $msj = ['!Actualizado!', 'Se actualizo el Perfil', 'success'];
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

    public function actuacredenciales()
    {
        $data = User::find($this->idy);
        if($this->passwordy != null){
            $data->password = Hash::make($this->passwordy);
            $data->save();
        }
        $this->reset();
        $msj = ['!Actualizado!', 'Se actualizaron las credenciales', 'success'];
        $this->emit('ok', $msj);
    }

    public function delete($post)
    {
        $data = User::find($post);
        $data->password = "DASDASDASDADASDASDADAFACWFVDFGXVDVXV######********@@@@";
        $data->save();
        Auth::logout();
        return redirect()->route('login');
    }

    public function render()
    {
        return view('livewire.perfil')->extends('layouts.plantilla_back')->section('contenido');
    }
}
