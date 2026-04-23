<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kependudukan extends Model
{
    //
    protected $guarded = [];

    public function agama()
    {
        return $this->belongsTo(Agama::class);
    }
}
