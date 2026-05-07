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

    
    //user - al singolare perché ogni prodotto avrà un solo utente collegato     
    public function user(){
         return $this->belongsTo(User::class);
    }             

    // questo metodo ci indica che quando richiamiamo il metodo user() ci ritorna l'utente collegato al prodotto
}
