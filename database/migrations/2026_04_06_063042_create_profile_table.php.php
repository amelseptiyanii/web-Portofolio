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
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users','id')->restrictOnDelete();
            $table->string('username');
            $table->string('foto_profil');
            $table->string('ringkasan_bio');
            $table->string('visi_profesional');
            $table->string('misi_profesional');
            $table->string('location');
            $table->date('date_of_birth');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};