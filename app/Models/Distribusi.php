<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Distribusi extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function hasilPanen()
    {
        return $this->belongsTo(HasilPanen::class, 'id_hasil_panen');
    }

    public function mitra()
    {
        return $this->belongsTo(Mitra::class, 'id_mitra');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}
