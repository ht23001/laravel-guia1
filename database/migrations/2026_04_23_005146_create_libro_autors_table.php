<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('libro_autor', function (Blueprint $table) {
        $table->id('id_libro_autor');

        //  hacia Libros
        $table->foreignId('id_libro')->constrained('libros', 'id_libro')->onDelete('cascade');

        //hacia autores
        $table->foreignId('id_autor')->constrained('autores', 'id')->onDelete('cascade');

        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('libro_autors');
    }
};
