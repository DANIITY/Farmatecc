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
        Schema::create('citas', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->date('fech');
            $table->unsignedBigInteger('id_espe');
            $table->unsignedBigInteger('id_doc')->nullable();
            $table->unsignedBigInteger('id_med')->nullable();
            $table->string('comentario')->nullable();
            $table->unsignedBigInteger('id_con')->nullable();
            $table->unsignedBigInteger('id_paciente')->nullable();

            $table->foreign('id_espe')->references('id')->on('especialidades');
            $table->foreign('id_doc')->references('id')->on('doctores');
            $table->foreign('id_con')->references('id')->on('consultorios');
            $table->foreign('id_paciente')->references('id')->on('pacientes');

            $table->index('id_espe');
            $table->index('id_doc');
            $table->index('id_con');
            $table->index('id_paciente');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('citas');
    }
};
