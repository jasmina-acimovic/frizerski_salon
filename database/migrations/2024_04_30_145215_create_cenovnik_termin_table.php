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
        Schema::create('cenovnik_termin', function (Blueprint $table) {
            $table->id();
            $table->timestamps();

            $table->unsignedBigInteger("cenovnik_id");
            $table->foreign('cenovnik_id')->references('id')->on('cenovniks');

            $table->unsignedBigInteger("termin_id");
            $table->foreign('termin_id')->references('id')->on('termins');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cenovnik_termin');
    }
};
