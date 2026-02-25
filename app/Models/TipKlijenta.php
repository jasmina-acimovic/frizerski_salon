<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipKlijenta extends Model
{
    use HasFactory;
    public function ponude(){
        return $this->hasMany(Cenovnik::class);
}
}
