<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HasilPanen extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function petani()
    {
        return $this->belongsTo(Petani::class, 'id_petani');
    }

    public function distribusis()
    {
        return $this->hasMany(Distribusi::class, 'id_hasil_panen');
    }
}
