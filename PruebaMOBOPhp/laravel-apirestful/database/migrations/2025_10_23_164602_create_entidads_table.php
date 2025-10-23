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
        // Aqui voy a editar los campos conforme a la tarea propuesta
        Schema::create('entidades', function (Blueprint $table) {
            //Por defecto, al hacer la migracion, esa propiedad ya tiene un autoincremento y se define automaticamente como un PK de propiedad entero
            $table->id();
            $table->string('nombre');
            $table->text('descripcion');
            $table->enum('estado', ['activo', 'inactivo']);
            $table->timestamp('fecha_creacion')->useCurrent();
            //Establecemos el enum con los estados solicitados y usamos useCurrent que hace referencia a la fecha y hora actual de la DB al momento que se inserta un registro
            //Despues de estas modificaciones se procedemos a 'php artisan migrate'
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('entidades');
    }
};
