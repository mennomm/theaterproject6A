<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Speeldatum extends Model
{
    protected $table = 'speeldatums';

    protected $fillable =['datum', 'begintijd', 'uitverkocht'];

    public function voorstelling()
{
    return $this->belongsTo(Voorstelling::class);
}
}
