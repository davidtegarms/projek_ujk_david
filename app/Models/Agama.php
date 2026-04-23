<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agama extends Model
{
    //
    protected $guarded = [];

    public function kependudukans()
    {
        return $this->hasMany(Kependudukan::class);
    }
}
