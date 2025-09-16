<?php

namespace App\Http\Livewire;

use App\Models\Comments;
use App\Models\Post;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Auth;
use App\Models\User;



class Comentarios extends Component
{
    public $posts_id, $user_id, $comment_id, $mensaje, $mensaje1, $mensaje2;
    public $idx, $mensajex;
    public $autor;
    private $comment;
    public $subComentarios;
    public $postId;  

    public function mount($postId = 2){
        $this->postId = $postId;
    }

    public function crearComentario()
    {
        try {
            $this->validate([
                'mensaje' => 'required|string|max:1000',
                ],[
                'mensaje.required' => 'El campo Mensaje es obligatorio',
                'mensaje.string' => 'El campo Mensaje recibe solo cadena de texto',
                'mensaje.max' => 'El campo Mensaje debe contener maximo 1000 caracteres',
            ]);

            $user = new Comments();
            $user->posts_id = $this->postId;
            $user->user_id = Auth()->user()->id;
            $user->mensaje = $this->mensaje;
            $user->save();
            $this->reset(['mensaje']);
            $msj = ['!Registrado!', 'Se registró el comentario', 'success'];
            $this->emit('ok', $msj);
            $this->emit('actualizarcomponente');

        } catch (QueryException $e) {
            $msj = ['!ERROR!', 'se ha presentado un error: ', $e, 'danger'];
            $this->emit('ok', $msj);

        } catch (\Throwable $th) {
            $msj = ['!ERROR!', 'se ha presentado un error: ', $th, 'danger'];
            $this->emit('ok', $msj);
        }
    }

    public function crearSubComentario($catId)
    {
        try {
            $this->validate([
                'mensaje1' => 'required|string|max:1000',
            ],[
                'mensaje1.required' => 'El campo Mensaje es obligatorio',
                'mensaje1.string' => 'El campo Mensaje recibe solo cadena de texto',
                'mensaje1.max' => 'El campo Mensaje debe contener maximo 1000 caracteres',
            ]);
            $user = new Comments();
            $user->posts_id =  $this->postId;
            $user->user_id =  Auth()->user()->id;
            $user->mensaje =  $this->mensaje1;
            $user->comment_id =  $catId;
            $user->save();
            $this->reset(['mensaje1']);
            $msj = ['!Registrado!', 'Se registró el comentario', 'success'];
            $this->emit('ok', $msj);
            $this->emit('actualizarcomponente');

        } catch (QueryException $e) {

            $msj = ['!ERROR!', 'se ha presentado un error: ', $e, 'danger'];
            $this->emit('ok', $msj);

        } catch (\Throwable $th) {
            $msj = ['!ERROR!', 'se ha presentado un error: ', $th, 'danger'];
            $this->emit('ok', $msj);
        }
    }

    public function crearSubComentario1($catId)
    {
        try {
            $this->validate([
                'mensaje2' => 'required|string|max:1000',
            ],[
                'mensaje2.required' => 'El campo Mensaje es obligatorio',
                'mensaje2.string' => 'El campo Mensaje recibe solo cadena de texto',
                'mensaje2.max' => 'El campo Mensaje debe contener maximo 1000 caracteres',
            ]);
            $user = new Comments();
            $user->posts_id =  $this->postId;
            $user->user_id =  Auth()->user()->id;
            $user->mensaje =  $this->mensaje2;
            $user->comment_id =  $catId;
            $user->save();
            $this->reset();
            $msj = ['!Registrado!', 'Se registró el comentario', 'success'];
            $this->emit('ok', $msj);
            $this->emit('render');

            $data = Post::find($this->postId);
            // return redirect()->route('PostsDetalle', ['slug' => $data->slug]);
            $this->emit('actualizarcomponente');

        } catch (QueryException $e) {

            $msj = ['!ERROR!', 'se ha presentado un error: ', $e, 'danger'];
            $this->emit('ok', $msj);

        }
    }

    public function mensaje()
    {
        try {
            $this->validate([
                'mensaje' => 'required|string|max:1000',
            ],[
                'mensaje.required' => 'El campo Mensaje es obligatorio',
                'mensaje.string' => 'El campo Mensaje recibe solo cadena de texto',
                'mensaje.max' => 'El campo Mensaje debe contener maximo 1000 caracteres',
            ]);

            $msj = ['!Nos encantaría saber tu opinión!', 'Detectamos que aun no estas registrado en nuestra pagina 
            te invitamos a registrarte y disfrutar de este y muchos mas beneficios', 'success'];
            $this->emit('ok', $msj);

        } catch (QueryException $e) {

            $msj = ['!ERROR!', 'se ha presentado un error: ', $e, 'danger'];
            $this->emit('ok', $msj);

        }
    }

    public function datacliente($obj)
    {
        $this->idx = $obj['id'];
        $this->mensajex =  $obj['mensaje'];
    }

    public function actua()
    {
        try {

            $this->validate([
                'mensajex' => 'required|string|max:1000',
            ],[
                'mensajex.required' => 'El campo Mensaje es obligatorio',
                'mensajex.string' => 'El campo Mensaje recibe solo cadena de texto',
                'mensajex.max' => 'El campo Mensaje debe contener maximo 1000 caracteres',
            ]);
    
            $data = Comments::find($this->idx);
            $data->mensaje = $this->mensajex;
            $data->save();
            $msj = ['!Actualizado!', 'Se actualizo el Comentario', 'success'];
            $this->emit('ok', $msj);

        } catch (QueryException $e) {

            $msj = ['!ERROR!', 'se ha presentado un error: ', $e, 'danger'];
            $this->emit('ok', $msj);

        }
    }

    protected $listeners = ['render', 'delete'];

    public function delete($data)
    {
        try { 

            Comments::where('id',$data)->first()->delete();

        } catch (QueryException $e) {

            $msj = ['!ERROR!', 'se ha presentado un error: ', $e, 'danger'];
            $this->emit('ok', $msj);

        }
    }

    public function render()
    {
        $this->autor = User::class;
        $this->comment = Comments::where('posts_id', $this->postId)
                        ->whereNull('comment_id')
                        ->orderBy('id','DESC')
                        ->get();
        
        $this->subComentarios = Comments::all();
                
        return view('livewire.comentarios')->extends('layouts.plantilla')->section('content');
    }
}
