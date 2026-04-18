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
    Schema::create('personal_administrativos', function (Blueprint $table) {
        $table->id();
        $table->string('foto')->nullable();
        $table->string('rol');
        $table->string('nombres');
        $table->string('apellidos');
        $table->string('ci')->unique();
        $table->date('fecha_nacimiento');
        $table->string('telefono');
        $table->string('profesion');
        $table->string('email')->unique();
        $table->string('direccion');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personal_administrativos');
    }
};
