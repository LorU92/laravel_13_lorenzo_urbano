<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    protected $fillable = [
        'name'
    ];

    // RELAZIONE TRA TAGS E ARTICOLI - MANY TO MANY
    // relazione tra i tags e gli Articles attraverso la tabella pivot article_tag
    // un tag può appartenere a più articoli, quindi è una relazione many to many
    public function articles()
    {
        return $this->belongsToMany(Article::class);
    }
}
