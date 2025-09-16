<?php

namespace App\Http\Livewire;

use App\Models\Post;
use Livewire\Component;
use Livewire\WithPagination;


class PostsDetalle extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';
    public $posts;
    public $name, $slug, $extract, $body, $category_id, $idy;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount($slug){
        $this->posts = Post::where('slug', $slug)->first();
        $this->idy = $this->posts->id;
        $this->name = $this->posts->name;
        $this->extract =  $this->posts->extract;
        $this->slug =  $this->posts->slug;
        $this->body = $this->posts->body;
        $this->category_id = $this->posts->category_id;
    }

    protected $listeners = ['actualizarcomponente'];

    public function actualizarcomponente(){
        $this->render();
    }

    public function getBlogdetalleProperty()
    {
        return Post::where('category_id', $this->posts->category_id)
            ->where('status', 2)
            ->orderBy('id', 'DESC')
            ->paginate(2);
    }
    
    public function render()
    {
        return view('livewire.posts-detalle')->extends('layouts.plantilla')->section('content');
    }
}
