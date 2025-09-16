<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comments extends Model
{
    use HasFactory;
    protected $table = 'comments';

    public function getKeyName(){
        return "id";
    }

    public $fillable = [
        'id',
        'posts_id',
        'user_id',
        'comment_id',
        'mensaje',
        'created_at',
        'updated_at'
    ];
}
