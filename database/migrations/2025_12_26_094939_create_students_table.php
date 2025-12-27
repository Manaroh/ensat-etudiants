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
    Schema::create('students', function (Blueprint $table) {
        $table->id();

        $table->string('apogee', 30)->unique();
        $table->string('nom', 100);
        $table->string('prenom', 100);
        $table->string('email', 150)->unique();
        $table->string('telephone', 30)->nullable();

        // stocke le chemin ex: students/abc.jpg
        $table->string('photo')->nullable();

        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
