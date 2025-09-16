<?php

namespace App\Http\Livewire;

use App\Models\Category;
use Livewire\Component;

class BlogCategorias extends Component
{
    public $categorias;

    public function mount()
    {
        $this->categorias = Category::where('status', 2)->get();
    }

    public function render()
    {
        return view('livewire.blog-categorias');
    }
}
