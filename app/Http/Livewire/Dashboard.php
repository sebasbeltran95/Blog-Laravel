<?php

namespace App\Http\Livewire;

use App\Models\Category;
use App\Models\Contactanos;
use App\Models\Post;
use App\Models\User;
use Livewire\Component;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class Dashboard extends Component
{
    public $post;
    public $card_post_año;
    public $card_post_mes;
    public $mensajes_post_año;
    public $mensajes_pendientes_post_mes;
    public $mensajes_respondidos_post_mes;
    public $usuarios_registrados;
    public $categorias;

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


        // me trae todos los posts que se publicaron en el año actual
        $this->card_post_año = Post::whereYear('created_at', Carbon::now()->year)->count();

        // me trae todos los posts que se publicaron por año actual y mes actual
        $this->card_post_mes = Post::whereYear('created_at', Carbon::now()->year)
                            ->whereMonth('created_at', Carbon::now()->month)
                            ->count();

        // me trae cuantos usuarios hay creados
        $this->usuarios_registrados = User::count();

        // me trae todas las categorias creadas
        $this->categorias = Category::count();

        // me trae todos los mensajes que estan pendientes por año actual y mes actual
        $this->mensajes_pendientes_post_mes = Contactanos::whereYear('created_at', Carbon::now()->year)
                            ->whereMonth('created_at', Carbon::now()->month)
                            ->where('status', 1)
                            ->count();

        // me trae todos los mensajes que se respondieron por año actual y mes actual
        $this->mensajes_respondidos_post_mes = Contactanos::whereYear('created_at', Carbon::now()->year)
        ->whereMonth('created_at', Carbon::now()->month)
        ->where('status', 2)
        ->count();

        // me trae todos los mensajes que se publicaron en el año actual
        $this->mensajes_post_año = Contactanos::whereYear('created_at', Carbon::now()->year)->count();



        // consulta graficas 
        $this->post = Post::selectRaw('MONTH(created_at) AS month, COUNT(*) AS posts')
        ->whereYear('created_at', Carbon::now()->year)  // Filtra por el año actual
        ->groupByRaw('MONTH(created_at)')  // Agrupamos por el número del mes
        ->orderByRaw('MONTH(created_at) DESC')  // Ordenamos de manera descendente por el número de mes
        ->get()
        ->map(function ($item) {
            // Creamos un array con el mes (por nombre) y el número de posts
            $monthNames = [
                1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril', 5 => 'Mayo', 6 => 'Junio',
                7 => 'Julio', 8 => 'Agosto', 9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
            ];
            
            
            return [
                'Meses' => $monthNames[$item->month],  // Nombre del mes usando el número
                'Value' => $item->posts  // Cantidad de posts
            ];
        })
        ->toArray();  // Convertir a un array simple para pasarlo a JavaScript
    }
   

   
    public function render()
    {
        return view('livewire.dashboard')->extends('layouts.plantilla_back')->section('contenido');
    }
}
