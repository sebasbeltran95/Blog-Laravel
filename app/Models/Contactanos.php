<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contactanos extends Model
{
    use HasFactory;
    protected $table = 'contactanos';

    public function getKeyName(){
        return "id";
    }

    public $fillable = [
        'id',
        'nombre_completo',
        'email',
        'mensaje',
        'created_at',
        'updated_at'
    ];
}
