<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipUsluge extends Model
{
    use HasFactory;
    public function usluge(){
        return $this->hasMany(Cenovnik::class);
    }

}

