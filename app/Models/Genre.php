<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Genre extends Model
{
    protected $table = 'genres';

    protected $fillable = ['genre', 'beschrijving'];

    public function voorstellingen()
    {
        return $this->hasMany(Voorstelling::class);
    }
}
