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
    Schema::create('detalle_prestamos', function (Blueprint $table) {
        $table->id('id_detalle');

        // Las dos garras (FKs)
        $table->foreignId('id_prestamo')->constrained('prestamos');
        $table->foreignId('id_libro')->constrained('libros', 'id_libro');

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detalle_prestamos');
    }
};
