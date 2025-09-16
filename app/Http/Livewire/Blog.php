<?php

namespace App\Http\Livewire;

use App\Models\Category;
use App\Models\Post;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;


class Blog extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';
    public $categoriasz, $categoria;
    public $search  = "", $categoriax = "";
    public $comment;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function getBlogProperty()
    {
        // Iniciar la consulta base
        $query = Post::where('status', 2);
    
        // Verificar si hay un término de búsqueda
        if ($this->search != "") {
            $query->where(function ($q) {
                $q->where('name', 'LIKE', '%' . $this->search . '%')
                  ->orWhere('extract', 'LIKE', '%' . $this->search . '%')
                  ->orWhere('body', 'LIKE', '%' . $this->search . '%');
            });
        }
    
        // Verificar si hay un filtro por categoría
        if ($this->categoriax != "") {
            $query->where('category_id', 'LIKE', '%' . $this->categoriax . '%');
        }
    
        // Ordenar los resultados y paginar
        $posts = $query->orderBy('id', 'DESC')->paginate(5);

        // Contar los comentarios manualmente para cada post
        foreach ($posts as $post) {
            $post->comments_count = DB::table('comments')->where('posts_id', $post->id)->count();
        }
    
        return $posts;
    }

    public function render()
    {
        $this->categoria = Category::all();
        return view('livewire.blog')->extends('layouts.plantilla')->section('content');
    }
}
