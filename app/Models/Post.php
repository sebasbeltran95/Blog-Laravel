<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;
    protected $table = 'posts';

    public function getKeyName(){
        return "id";
    }

    public $fillable = [
        'id',
        'name',
        'slug',
        'extract',
        'body',
        'imagen',
        'status',
        'category_id',
        'user_id',
        'created_at',
        'updated_at'
    ];
}
