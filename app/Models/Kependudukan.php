<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Pekerjaan;

class Kependudukan extends Model
{
    //
    protected $guarded = [];

    public function agama()
    {
        return $this->belongsTo(Agama::class);
    }
        public function pekerjaan()
    {
        return $this->belongsTo(Pekerjaan::class);
    }
}
