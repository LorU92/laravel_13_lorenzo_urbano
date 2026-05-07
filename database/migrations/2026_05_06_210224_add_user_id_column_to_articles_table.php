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
        Schema::table('articles', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable();
            // nullable() - nel caso sono presenti prodotti già presenti nel database prendono null
            $table->foreign('user_id')->references('id')->on('users');
            // definizione della chiave esterna che fa riferimento alla colonna id della tabella users
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn(['user_id']);
        });
    }
};
