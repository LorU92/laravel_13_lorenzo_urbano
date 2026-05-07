<x-layout>

    <header>
        <div class="container h-100">
            <div class="row justify-content-center align-content-center h-100">
                <div class="col-12 col-md-6">
                    <h1 class="text-center">PROFILO DI {{Auth::user()->name}}</h1>
                </div>
            </div>
        </div>
    </header>

    {{-- reindirizzare un messaggio dopo l'inserimento corretto del prodotto --}}
    <x-display-message></x-display-message>

    <div class="container">
        <div class="row mt-5">
                {{-- utilizzo questa sintassi per passare al componente tutto il riferimento dell'oggetto articles senza separare le varie informazioni in singole proprietà  --}}
                @forelse(Auth::user()->articles as $article)
                <x-cardarticle
                    :article="$article">
                </x-cardarticle>                    
                @empty
                    <h3>Nessun articolo trovato.</h3>
                @endforelse
            </div>
    </div>
</div>

</x-layout>