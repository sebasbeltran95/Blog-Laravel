<?php

namespace App\Http\Livewire;

use App\Models\Category as ModelsCategory;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Auth;

class Category extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';
    public $name, $slug, $status;
    public $idx, $namex, $slugx, $statusx;
    public $search  = "";
    public $idu, $descripcion_url;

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

    public function getCategoryProperty()
    {
        if($this->search == ""){
            return ModelsCategory::orderBy('id','DESC')->paginate(5);
        } else {
            return ModelsCategory::
            orWhere('name', 'LIKE', '%'.$this->search.'%')
            ->orWhere('slug', 'LIKE', '%'.$this->search.'%')
            ->paginate(3);
        } 
    }


    // El slug lo que entiendo viene siendo como la ruta dinamica que va a tener cada
    // categoria que se cree
    public function crear()
    {
        try { 

            $this->validate([
                'name' => 'required|string|max:255',
                'status' => 'required|numeric',
            ],[
                'name.required' => 'El campo Nombre es obligatorio',
                'name.string' => 'El campo Nombre recibe solo cadena de texto',
                'name.max' => 'El campo Nombre debe contener maximo 255 caracteres',
                'status.required' => 'El campo Estado es obligatorio',
                'status.numeric' => 'El campo Estado recibe solo numeros enteros',
            ]);
    
            $categoria_existe = ModelsCategory::where('name', $this->name)->first();     
dd($categoria_existe);
            if($categoria_existe){
                dd('entro');
                // Transforma 'name' a 'slug' y elimina caracteres especiales
                $slug = strtolower($this->name); // Convertir a minúsculas
                $slug = preg_replace('/[^a-z0-9\s-]/', '', $slug); // Eliminar caracteres especiales
                $slug = preg_replace('/[\s-]+/', '-', $slug); // Reemplazar espacios y guiones por un solo guion medio
        
        
                $user = new ModelsCategory();
                $user->name =  $this->name;
                $user->slug =  $slug;
                $user->status =  $this->status;
                $user->save();
        
                // Ahora que tenemos el ID, concatenamos el slug con el ID
                $user->slug = $slug . '-' . $user->id;  // Concatenamos el ID al final del slug
                $user->save();  // Actualizamos el slug con el ID
                $this->reset();
                $msj = ['!Registrado!', 'Se registro la Categoria', 'success'];
                $this->emit('ok', $msj);
            } else {
                dd('entro1');
                $msj = ['!ERROR!', 'La categoria ya existe', 'danger'];
                $this->emit('ok', $msj);
            }



        } catch (QueryException $e) {

            $msj = ['!ERROR!', 'se ha presentado un error: ', $e, 'danger'];
            $this->emit('ok', $msj);

        }
    }

    public function cargacategory($obj)
    {
        $this->idx =  $obj['id'];
        $this->namex =  $obj['name'];
        $this->statusx =  $obj['status'];
    }

    public function cargarURL($obj){

        $temp = ModelsCategory::find($obj['id']);

        $this->idu = $temp->id;
        $this->descripcion_url = $temp->slug;
    }

    public function actua()
    {
        try { 

            $data = ModelsCategory::find($this->idx);
            $data->name = $this->namex;
            $data->status = $this->statusx;
    
            $slug1 = strtolower($data->name); 
            $slug1 = preg_replace('/[^a-z0-9\s-]/', '', $slug1); 
            $slug1 = preg_replace('/[\s-]+/', '-', $slug1); 
            $data->slug = $slug1. '-' . $data->id;
    
            $data->save();
            $msj = ['!Actualizado!', 'Se actualizo la Categoria', 'success'];
            $this->emit('ok', $msj);

          } catch (QueryException $e) {

            $msj = ['!ERROR!', 'se ha presentado un error: ', $e, 'danger'];
            $this->emit('ok', $msj);

        }
    }

    // public function delete($post)
    // {
    //     ModelsCategory::where('id',$post)->first()->delete();
    // }

    public function render()
    {
        return view('livewire.category')->extends('layouts.plantilla_back')->section('contenido');
    }
}
