<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tags', function (Blueprint $table) {
            $table->id();
            // aggiungiamo il campo name per il nome del tag
            $table->string('name');
            $table->timestamps();
        });

        // Popoliamo la tabella con alcuni tag
        $tags = ['PHP', 'Laravel', 'JavaScript', 'Vue.js', 'React', 'CSS', 'HTML'];
        foreach ($tags as $tag) {
            // inseriamo ogni tag nella tabella (scriviamo direttamente nel database)
            // inserisci nella colonna 'name' il valore del tag e associa il relativo id
            DB::table('tags')->insert([
                'name' => $tag
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tags');
    }
};
