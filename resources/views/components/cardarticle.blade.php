            <div class="col-12 col-md-3 mt-5 d-flex justify-content-center">
            <div class="card" style="width: 20rem;">
                
                <img src="{{ $article->img == 'img/default.jpg' ? asset($article->img) : Storage::url($article->img) }}" class="card-img-top" alt="...">
                <div class="card-body">
                    <h5 class="card-title">{{$article->title}}</h5>
                    <p class="card-subtitlet">{{$article->subtitle}}</p>

                    {{-- TAGS --}}
                    {{-- $article->tags - restituisce sempre una collezione anche se vuota. 
                    Quindi se faccio un if con $article->tags mi restituisce sempre true e quindi la condizione è sempre verificata e quindi entra nell'if anche quando non ci sono tag associati all'articolo e quindi mostra un elemento html vuoto.\
                    isNotEmpty verifica se la collezione contiene almeno un elemento. 
                    Quindi entra nell'if e viene mostrato questo elemento in html --}}
                    @if($article->tags->isNotEmpty())
                        @foreach($article->tags as $tag)
                            {{-- per ogni tag che il nostro articolo ha mostrami un tag  --}}
                            <span class="badge text-bg-primary mb-3">{{$tag->name}}</span>
                        @endforeach
                    @endif

                    {{-- prendi l'oggetto article accedi all'utente associato e preleva la sua proprietà name --}}
                    <p class="card-text">Creato da {{$article->user->name}}</p>
                    <p class="card-text">{{\Illuminate\Support\Str::limit($article->description, 300)}}</p> 
                    {{-- dettaglio articolo  --}}
                    {{-- con compact indico tutto l'articolo ma si prendereà solo id --}}
                    <div class="d-flex justify-content-center gap-2">
                        <a href="{{route('article.show', compact('article'))}}" class="btn btn-primary p-1">Leggi tutto</a>
                        {{-- edit --}}
                        
                    {{-- esegui solo se l'utente è autenticato --}}
                    @auth
                        {{-- se l'articolo appartiene all'utente autenticato --}}
                        @if($article->user_id == Auth::id())      
                        
                        <a href="{{route('article.edit', compact('article'))}}" class="btn btn-secondary p-1">Modifica</a>
                        {{-- delete --}}
                        <form 
                        action="{{route('article.destroy', compact('article'))}}" 
                        method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-secondary p-1">Elimina</button>
                        </form>

                        @endif
                    @endauth

                    </div>
                </div>
            </div>          
            </div>