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
        Schema::create('termins', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->date("datum");
            $table->time("vreme");
            $table->string("status");
            $table->boolean('publish')->default(true);


            $table->unsignedBigInteger("klijent_id");
             $table->foreign('klijent_id')->references('id')->on('klijents')->onDelete('cascade'); ;

             $table->unsignedBigInteger("frizer_id");
             $table->foreign('frizer_id')->references('id')->on('frizers')->onDelete('cascade'); ;


        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('termins');
    }
};
