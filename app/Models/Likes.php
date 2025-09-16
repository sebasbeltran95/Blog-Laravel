<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Likes extends Model
{
    use HasFactory;
    protected $table = 'likes';

    public function getKeyName(){
        return "id";
    }

    public $fillable = [
        'id',
        'user_id',
        'comment_id',
        'likes',
        'dislikes',
        'created_at',
        'updated_at'
    ];
}
