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
        Schema::create('frizers', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string("ime");
            $table->string("prezime");
            $table->boolean('publish')->default(true);


            $table->unsignedBigInteger("kategorija_frizer_id");
             $table->foreign('kategorija_frizer_id')->references('id')->on('kategorija_frizers')->onDelete('cascade'); ;
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('frizers');
    }
};
