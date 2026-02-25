<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Frizer extends Model
{
    use HasFactory;
    public function kategorija()
    {
        return $this->belongsTo(KategorijaFrizer::class, 'kategorija_frizer_id');
    }
    public function termini(){
        return $this->hasMany(Termin::class);
    }
}
