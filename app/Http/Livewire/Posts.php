<?php

namespace App\Http\Livewire;

use App\Models\Category;
use App\Models\Etiqueta;
use App\Models\Post;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Auth;
use Livewire\WithFileUploads;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Imagick\Driver;
use Illuminate\Support\Str;


class Posts extends Component
{
    use WithFileUploads;
    use WithPagination;
    protected $paginationTheme = 'bootstrap';
    public $name, $slug, $extract, $body, $status, $category_id, $user_id;
    public $ide, $idy, $idx, $namex, $slugx, $extractx, $bodyx, $statusx, $category_idx, $user_idx, $imagenx;
    public $search  = "", $category, $categoryy, $usuario, $descripcion, $descripcion_extract, $tag;
    public $idurl, $descripcion_url;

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

    public function getPostsProperty()
    {
        if (Auth::user()->status == 2) {
            if (Auth::user()->rol == 'Admon') {
                if ($this->search == "") {
                    return Post::orderBy('id','DESC')->paginate(5);
                } else {
                    return Post::orWhere('name', 'LIKE', '%'.$this->search.'%')
                        ->orWhere('slug', 'LIKE', '%'.$this->search.'%')
                        ->orWhere('extract', 'LIKE', '%'.$this->search.'%')
                        ->orWhere('body', 'LIKE', '%'.$this->search.'%')
                        ->paginate(3);
                }
            } else {
                if ($this->search == "") {
                    return Post::where('user_id', Auth::user()->id)->orderBy('id', 'DESC')->paginate(5);
                } else {
                    return Post::where('user_id', Auth::user()->id)
                        ->orWhere('name', 'LIKE', '%'.$this->search.'%')
                        ->orWhere('slug', 'LIKE', '%'.$this->search.'%')
                        ->orWhere('extract', 'LIKE', '%'.$this->search.'%')
                        ->orWhere('body', 'LIKE', '%'.$this->search.'%')
                        ->paginate(3);
                }
            }
        }
    }

    // El slug lo que entiendo viene siendo como la ruta dinamica que va a tener cada
    // post que se cree
    public function crear()
    {
        try {
            $this->validate([
                'name' => 'required|string|max:60',
                'extract' => 'required|string|max:300',
                'body' => 'required|string|max:2000 ',
                'category_id' => 'required|numeric',
            ],[
                'name.required' => 'El campo Nombre Posts es obligatorio',
                'name.string' => 'El campo Nombre Posts recibe solo cadena de texto',
                'name.max' => 'El campo Nombre Posts debe contener maximo 60 caracteres',
                'extract.required' => 'El campo Resumen es obligatorio',
                'extract.string' => 'El campo Resumen recibe solo cadena de texto',
                'extract.max' => 'El campo Resumen debe contener maximo 300 caracteres',
                'body.required' => 'El campo body es obligatorio',
                'body.string' => 'El campo body recibe solo cadena de texto',
                'body.max' => 'El campo body debe contener maximo 2000  caracteres',
                'category_id.required' => 'El campo Categoria es obligatorio',
                'category_id.numeric' => 'El campo Categoria recibe solo numeros enteros',
            ]);
             // Transforma 'name' a 'slug' y elimina caracteres especiales
             $slug = strtolower($this->name); // Convertir a minúsculas
             $slug = preg_replace('/[^a-z0-9\s-]/', '', $slug); // Eliminar caracteres especiales
             $slug = preg_replace('/[\s-]+/', '-', $slug); // Reemplazar espacios y guiones por un solo guion medio
    
            $user = new Post();
            $user->name =  $this->name;
            $user->slug =  $slug;
            $user->extract =  $this->extract;
            $user->body =  $this->body;
            $user->status =  1;
            $user->category_id =  $this->category_id;
            $user->user_id =  Auth()->user()->id;
            $user->save();
    
            // Ahora que tenemos el ID, concatenamos el slug con el ID
            $user->slug = $slug . '-' . $user->id;  // Concatenamos el ID al final del slug
            $user->save();  // Actualizamos el slug con el ID
            $this->reset();
            $msj = ['!Registrado!', 'Se registro el Posts', 'success'];
            $this->emit('ok', $msj);

        } catch (QueryException $e) {

            $msj = ['!ERROR!', 'se ha presentado un error: ', $e, 'danger'];
            $this->emit('ok', $msj);

        }
    }

    public function cargarbody($obj){

        $temp = Post::find($obj['id']);

        $this->idy = $temp->id;
        $this->descripcion = $temp->body;
    }

    public function cargarURL($obj){

        $temp = Post::find($obj['id']);

        $this->idurl = $temp->id;
        $this->descripcion_url = $temp->slug;
    }

    public function cargarextract($obj){

        $temp = Post::find($obj['id']);

        $this->ide = $temp->id;
        $this->descripcion_extract = $temp->extract;
    }

    public function datacliente($obj)
    {
        $this->idx = $obj['id'];
        $this->namex =  $obj['name'];
        $this->bodyx = $obj['body'];
        $this->extractx = $obj['extract'];
        $this->statusx = $obj['status'];
        $this->category_idx = $obj['category_id'];
    }

    public function actua()
    {
        try {

            $this->validate([
                'namex' => 'required|string|max:60',
                'extractx' => 'required|string|max:300',
                'bodyx' => 'required|string|max:2000 ',
                'category_idx' => 'required|numeric',
                'statusx' => 'required|numeric',
            ],[
                'namex.required' => 'El campo Nombre Posts es obligatorio',
                'namex.string' => 'El campo Nombre Posts recibe solo cadena de texto',
                'namex.max' => 'El campo Nombre Posts debe contener maximo 60 caracteres',
                'extractx.required' => 'El campo Resumen es obligatorio',
                'extractx.string' => 'El campo Resumen recibe solo cadena de texto',
                'extractx.max' => 'El campo Resumen debe contener maximo 300 caracteres',
                'bodyx.required' => 'El campo body es obligatorio',
                'bodyx.string' => 'El campo body recibe solo cadena de texto',
                'bodyx.max' => 'El campo body debe contener maximo 2000  caracteres',
                'category_idx.required' => 'El campo Categoria es obligatorio',
                'category_idx.numeric' => 'El campo Categoria recibe solo numeros enteros',
                'statusx.required' => 'El campo Status es obligatorio',
                'statusx.numeric' => 'El campo Status recibe solo numeros enteros',
            ]);
    
            $data = Post::find($this->idx);
            $data->name = $this->namex;
            $data->body = $this->bodyx;
            $data->extract = $this->extractx;
            $data->status = $this->statusx;
            $data->category_id = $this->category_idx;
            $slug1 = strtolower($data->name); 
            $slug1 = preg_replace('/[^a-z0-9\s-]/', '', $slug1); 
            $slug1 = preg_replace('/[\s-]+/', '-', $slug1); 
            $data->slug = $slug1. '-' . $data->id;

            if($this->imagenx){
                $radomName = Str::random(10);
                $manager = new ImageManager(new Driver());
                $image = $manager->read($this->imagenx)->toWebp(60)->save('post_Img/'.$radomName.'.webp');
                if($data->imagen){
                    unlink($data->imagen);
                }
                $data->imagen = 'post_Img/'.$radomName.'.webp';
            }

            $data->save();
            $this->reset(['imagenx']);
            $msj = ['!Actualizado!', 'Se actualizo el Posts', 'success'];
            $this->emit('ok', $msj);

        } catch (QueryException $e) {

            $msj = ['!ERROR!', 'se ha presentado un error: ', $e, 'danger'];
            $this->emit('ok', $msj);

        }
    }

    public function delete($post)
    {
        try { 

            Post::where('id',$post)->first()->delete();

         } catch (QueryException $e) {

            $msj = ['!ERROR!', 'se ha presentado un error: ', $e, 'danger'];
            $this->emit('ok', $msj);

        }
    }

    public function render()
    {
        $this->category = Category::where('status',2)->get();
        $this->categoryy = Category::class;
        $this->usuario =  User::class;
        return view('livewire.posts')->extends('layouts.plantilla_back')->section('contenido');
    }
}
