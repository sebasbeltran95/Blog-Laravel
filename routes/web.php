<?php

use App\Http\Livewire\Blog;
use App\Http\Livewire\Category;
use App\Http\Livewire\Comentarios;
use App\Http\Livewire\Contactanos;
use App\Http\Livewire\ContactanosBack;
use App\Http\Livewire\ContactanosDashboard;
use App\Http\Livewire\ContactanosHistorial;
use App\Http\Livewire\Dashboard;
use App\Http\Livewire\Etiqueta;
use App\Http\Livewire\Perfil;
use App\Http\Livewire\Posts;
use App\Http\Livewire\PostsCategorias;
use App\Http\Livewire\PostsDetalle;
use App\Http\Livewire\Usuarios;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;



// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/login',function(){ return redirect('login'); })->name('login');
Route::get('/', Blog::class)->name('blog');
Route::get('/PostsDetalle/{slug}', PostsDetalle::class)->name('PostsDetalle');
Route::get('/PostsCategorias/{slug}', PostsCategorias::class)->name('PostsCategorias');
Route::get('/contactanos', Contactanos::class)->name('contactanos');
Route::get('/prueba', Comentarios::class)->name('prueba');


// Auth::routes(['register' => false]);
Auth::routes();

Route::group(['middleware' => ['auth']], function (){
    Route::get('/dashbaord', Dashboard::class)->name('dashbaord');
    Route::get('/posts', Posts::class)->name('posts');
    Route::get('/category', Category::class)->name('category');
    Route::get('/perfil', Perfil::class)->name('perfil');
    Route::get('/user', Usuarios::class)->name('user');
    Route::get('/contactanosBack', ContactanosBack::class)->name('contactanosBack');
    Route::get('/contactanosDashboard', ContactanosDashboard::class)->name('contactanosDashboard');
    Route::get('/contactanosHistorial', ContactanosHistorial::class)->name('contactanosHistorial');
});
