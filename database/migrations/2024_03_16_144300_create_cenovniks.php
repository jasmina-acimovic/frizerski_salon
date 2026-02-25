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
        Schema::create('cenovniks', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string("naziv");
            $table->boolean('publish')->default(true);


            $table->unsignedBigInteger("tip_usluge_id");
            $table->foreign('tip_usluge_id')->references('id')->on('tip_usluges') ;

            $table->unsignedBigInteger("duzina_kose_id")->nullable();
            $table->foreign('duzina_kose_id')->references('id')->on('duzina_koses');
            ;

            $table->unsignedBigInteger("tip_klijenta_id");
            $table->foreign('tip_klijenta_id')->references('id')->on('tip_klijentas');

            $table->decimal("cena", 8, 2);


        });
    }

    /**
     * Reverse the migrations.
     */


        public function down(): void
        {
            Schema::dropIfExists('cenovniks');
         }
        };

