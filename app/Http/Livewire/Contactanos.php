<?php

namespace App\Http\Livewire;

use Livewire\Component;

class Contactanos extends Component
{
    public function render()
    {
        return view('livewire.contactanos')->extends('layouts.plantilla')->section('content');
    }
}
