<?php

namespace App\Http\Controllers;

use App\Http\Requests\ArticleRequest;
use App\Models\Article;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $articles = Article::all(); 
        // recupera tutti gli articoli e salva in una colleizone
        return view('article.index', compact('articles') //in compact passare la chiave
        // ['articles' => $articles]
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        // RELAZIONE MANY TO MANY 
        // recupera tutti i tag per poterli mostrare nella vista di create e associarli all'articolo che stiamo creando

        // recupera tutti i tag e salva in una collezione
        Tag::all(); 

        // salviamo in una variabile la collezione per poterla passare alla vista attraverso compact
        $tags = Tag::all();
        //SELCT * FROM tags

        return view('article.create', compact('tags'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ArticleRequest $request)
    {
        // SALVO IN VARIABILI I DATI INSERITI DALL'UTENTE 
        $_title = $request->input('title');
        $_subtitle = $request->input('subtitle');
        $_description = $request->input('description');
        
    
        // METODO 2 MASS ASSIGNMENT + CONTROLLO SE L'UTENTE HA PASSATO L'IMMAGINE O NO
                // creo l'articolo indipendentemente se l'utente ha passato l'immagine oppure no poi..
                //MASS ASSIGNMENT
                $article = Article::create([
                    'title' => $_title,
                    'subtitle' => $_subtitle,
                    'description' => $_description,
                    'user_id' => Auth::user()->id // prendo l'id dell'utente loggato e lo salvo nella colonna user_id del database

                    ]);
                // fino a qui l'immagine dell'articolo è quella di default inserita nel model

                // .. mi chiedo poi l'utente mi ha passato l'immagine?
                // se si - mi cicla l'if 
                    if($request->file('img')){
                        // devo sovrascrivere l'immagine di default con quella passata dall'utente
                        // salviamo in una variabile che risulta essere quella di default
                        $article->img = $request->file('img')->store('img', 'public'); //salva l'immagine nel percorso 'storage/app/public/img' e ritorna il path da salvare nel database
                        // salvami l'immagine nel database
                        // in questo modo sovrascrivo il defeault inserito nel metod
                        $article->save();
                    }

                // RELAZIONE MANY TO MANY - METODO ATTACH
                //dall'oggetto $article metodo attach() per scrivere nella tabella pivot article_tag i tag associati che ha passato l'utente attraverso il form di create.

                    $article
                        ->tags() 
                        //qui sto utilizzando il metodo di relazione many to many che ho definito nel modello. 
                        // Voglio lavorare sulla relazione many to many, quindi richiamo il metodo di relazione che ha associato il model article al model tag.
                        // Compio questa operazione quando devo scrivere nel database. 
                        ->attach($request->tags); 
                        //con il metodo attach gli passo gli id degli oggetti che voglio mettere in relazione al modello di partenza.
                        // ovvero quelli selezionati dall'utente nel form di create attraverso i checkbox dei tag.

        // ritorna alla pagina di create con un messaggio di successo
        return redirect(route('article.index'))->with('message', 'articolo inserito con successo');

    }

    /**
     * Display the specified resource.
     */
    public function show(Article $article)
    {
        return view('article.show', compact('article'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Article $article)
    {

        // in questo modo vedo tutti i tag nella view edit
        $tags = Tag::all();

        // inseriamo un controllo per verificare che l'articolo da modificare appartiene all'utente loggato
        if($article->user_id == Auth::id()){
             return view('article.edit', compact('article', 'tags'));
        }else{
        // altrimenti ritorna alla pagina di index con un messaggio
            return redirect(route('article.index'))->with('message', 'non puoi modificare questo articolo');
        }
       
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Article $article)
    {
        // inseriamo un controllo per verificare che l'articolo da modificare appartiene all'utente loggato (proteggiamo la rotta)
        if($article->user_id == Auth::id()){
            // se assegna a $img un valore l'utente allo $img viene popolato
                if ($request->file('img')){
                    $_img = $request
                            ->file('img') //cattura upload 
                            ->store('img', 'public'); // salva il file nel percorso 'storage/app/public/img'
                }else{
                    $_img = $article->img;
                }

            // modifica l'articolo assegnando ai fillable del metodo i nuovi dati attraverso update() che accetta un array (come create())
            // Aggiorna i dati del request in store(request)
            $article->update([
                'title' => $request->input('title'),
                'subtitle' => $request->input('subtitle'),
                'description' => $request->input('description'),
                'img' => $_img
            ]);
                
            // METODO MANY TO MANY - SYNC
            $article->tags()->sync($request->tags);
            // sincronizza la relazione aggiornata tra i tag selezionati dall'utente e l'articolo che stiamo modificando. 
            // Il metodo sync() accetta un array di id dei tag selezionati dall'utente nella form di modifica.


            // ritorna alla pagina di index con un messaggio di successo
            return redirect(route('article.index'))->with('message', 'articolo modificato con successo');
        }else{
            // altrimenti ritorna alla pagina di index con un messaggio di errore
            return redirect(route('article.index'))->with('message', 'non puoi modificare questo articolo');
        }
    }
    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Article $article)
    {
        // METODO MANY TO MANY - DETACH
        $article->tags()->detach(); 
        //elimina tutti i record relazionati tra i tag e gli articoli nella tabella pivot article_tag.
        // Il metodo detach() rimuove tutte le associazioni tra i tag e l'articolo specificato, senza eliminare i record dei tag stessi dal database.


        // inseriamo un controllo per verificare che l'articolo da modificare appartiene all'utente loggato (proteggiamo la rotta)
        if($article->user_id == Auth::id()){
            $article->delete();
            return redirect(route('article.index'))->with('message', 'articolo eliminato con successo');
        }else{
            return redirect(route('article.index'))->with('message', 'non puoi eliminare questo articolo');
        }
    }
}
