<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plush extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'user_name',
        'email',
        'manga_title',
        'price',
    ];
}
