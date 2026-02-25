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
        Schema::create('klijents', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string("ime");
            $table->string("prezime");
            $table->string("broj_telefona");
            $table->boolean('publish')->default(true);



        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('klijents');
    }
};
