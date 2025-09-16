<?php

namespace App\Http\Livewire;

use Livewire\Component;

class ContactanosBack extends Component
{
    public function render()
    {
        return view('livewire.contactanos-back')->extends('layouts.plantilla_back')->section('contenido');
    }
}
