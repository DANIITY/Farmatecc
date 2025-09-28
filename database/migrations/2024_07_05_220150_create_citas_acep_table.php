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
        Schema::create('citas_acep', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->unsignedBigInteger('id_cita');
            $table->date('fech');
            $table->unsignedBigInteger('id_espe');
            $table->unsignedBigInteger('id_doc');
            $table->foreign('id_cita')->references('id')->on('citas');
            $table->foreign('id_espe')->references('id')->on('especialidades');
            $table->foreign('id_doc')->references('id')->on('doctores');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('citas_acep');
    }
};
