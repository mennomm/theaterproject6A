<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Voorstelling extends Model
{
    protected $table = 'voorstellingen';
    protected $fillable = ['titel', 'maker1', 'maker2', 
    'beschrijving', 'duur_minuten', 'minimumleeftijd', 'ticketprijs'];

    public function genre()
{
    return $this->belongsTo(Genre::class);
}

public function speeldatums()
{
    return $this->hasMany(Speeldatum::class);
}
}
