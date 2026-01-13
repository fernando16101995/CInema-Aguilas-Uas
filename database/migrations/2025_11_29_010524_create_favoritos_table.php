<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
 public function up()
{
    Schema::dropIfExists('favoritos'); // Borramos la anterior para recrearla bien
    Schema::create('favoritos', function (Blueprint $table) {
        $table->id();
        $table->string('perfil_id'); // ID de MongoDB
        $table->unsignedBigInteger('pelicula_id'); // ID de Postgres
        $table->timestamps();

        $table->foreign('pelicula_id')->references('id')->on('peliculas')->onDelete('cascade');
        $table->unique(['perfil_id', 'pelicula_id']);
    });
}

    /** 
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('favoritos');
    }
};
