<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // ONE TO MANY
    //https://laravel.com/docs/11.x/eloquent-relationships#one-to-one

    // articles - al plurale perché più articoli collegati ad un user
    // richiamiamo il modello Article e ci ritorna tutti gli articoli collegati a quell'utente
    // un utente può avere più articoli, quindi è una relazione one to many
    // quando richiamiamo il metodo articles() ci ritorna tutti gli articoli collegati a quell'utente
    public function articles(){
        return $this->hasMany(Article::class);
    }
}
