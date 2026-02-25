<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cenovnik extends Model
{
    use HasFactory;

    public function tipUsluge(){
        return $this->belongsTo(TipUsluge::class);
    }

    public function duzinaKose(){
        return $this->belongsTo(DuzinaKose::class);
}
    public function tipKlijenta(){
        return $this->belongsTo(TipKlijenta::class, 'tip_klijenta_id');
    }

    public function termini()
    {
        return $this->belongsToMany(Termin::class);
    }


}
