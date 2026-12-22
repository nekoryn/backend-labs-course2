<?php

namespace App\Models;

use Database\Factories\ArticleViewFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArticleView extends Model
{
    /** @use HasFactory<ArticleViewFactory> */
    use HasFactory;

    protected $fillable = [
        'url',
    ];
}
