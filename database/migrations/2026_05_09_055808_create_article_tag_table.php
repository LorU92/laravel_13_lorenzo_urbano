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
        Schema::create('article_tag', function (Blueprint $table) {
            $table->id();
           

            // forein key - article_id e tag_id
            // creiamo due colonne che fanno riferimento alle tabelle article e tag

            // article_id
            $table->unsignedBigInteger('article_id')->nullable();
            $table->foreign('article_id')->references('id')->on('articles');

            // tag_id
            $table->unsignedBigInteger('tag_id')->nullable();
            $table->foreign('tag_id')->references('id')->on('tags');

            $table->timestamps();


        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {   
        // non c'è bisogno di eliminare prima il vincolo referenziale perché i vincoli sono all'interno della tabella pivot stessa.
        Schema::dropIfExists('article_tag');
    }
};
