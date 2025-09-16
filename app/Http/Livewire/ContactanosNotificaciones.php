<?php

namespace App\Http\Livewire;

use App\Models\Contactanos;
use Livewire\Component;

class ContactanosNotificaciones extends Component
{
    public $contar;

    public function mount()
    {
        // traigame todas las notificaciones que tengan estatus 1 y cuentemelas
        $this->contar = Contactanos::where('status', 1)->count();
    }


    public function render()
    {
        return view('livewire.contactanos-notificaciones');
    }
}
