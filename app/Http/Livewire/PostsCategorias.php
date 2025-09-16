<?php

namespace App\Http\Livewire;

use App\Models\Category;
use App\Models\Post;
use Livewire\Component;
use Livewire\WithPagination;


class PostsCategorias extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';
    public $search  = "";
    public $category;
    public $name, $slug, $extract, $body;

    public function mount($slug){
        $this->category = Category::where('slug', $slug)->first();
        $this->name = $this->category->name;
        $this->extract =  $this->category->extract;
        $this->slug =  $this->category->slug;
    }

    public function getTecnologiaProperty()
    {
        if($this->search == ""){
            return Post::where('status',"2")
                    ->where('category_id', $this->category->id)
                    ->orderBy('id','DESC')->paginate(5);
        } else {
            return Post::orwhere('status',2)
            ->orWhere('name', 'LIKE', '%'.$this->search.'%')
            ->orWhere('slug', 'LIKE', '%'.$this->search.'%')
            ->paginate(3);
        } 
    }

    public function render()
    {
        return view('livewire.posts-categorias')->extends('layouts.plantilla')->section('content');
    }
}
