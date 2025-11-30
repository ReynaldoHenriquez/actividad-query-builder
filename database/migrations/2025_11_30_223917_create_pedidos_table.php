<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();  // ID del pedido
            $table->foreignId('usuario_id')->constrained('usuarios');  // Relación con usuarios
            $table->decimal('total', 8, 2);  // Total con 2 decimales
            $table->string('producto');  // Nombre del producto
            $table->integer('cantidad');  // Cantidad
            $table->timestamps();  // Fechas
        });
    }

    public function down()
    {
        Schema::dropIfExists('pedidos');
    }
};