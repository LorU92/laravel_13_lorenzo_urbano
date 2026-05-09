<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model 
{
    protected $fillable = [
        'title',
        'subtitle',
        'description',
        'img',
        'user_id'
    ];

    // RELAZIONE TRA ARTICOLI E UTENTI - MANY TO ONE
    //user - al singolare perché ogni prodotto avrà un solo utente collegato 
    // ogni articolo appartiene ad un solo utente
    // questo metodo ci indica che quando richiamiamo il metodo user() ci ritorna l'utente collegato al prodotto    
    public function user(){
         return $this->belongsTo(User::class);
    }             
    
    // RELAZIONE TRA ARTICOLI E TAGS - MANY TO MANY
    // relazione tra i tags e gli Articles attraverso la tabella pivot article_tag
    // una articolo può appartenere a più tag, quindi è una relazione many to many
    // quando richiamiamo il metodo tags() ci ritorna tutti i tag collegati a quell'articolo
    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }
}
