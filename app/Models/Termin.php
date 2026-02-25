<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Termin extends Model
{
    use HasFactory;
    public function klijent(){
        return $this->belongsTo(Klijent::class);
    }

    public function frizer(){
        return $this->belongsTo(Frizer::class);
    }
    public function ponude()
    {
        return $this->belongsToMany(Cenovnik::class);
    }

}
