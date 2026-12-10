<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $table = 'buku';

    protected $fillable = [
        'isbn',
        'nama penulis',
        'title',
        'jumlah_eksemplar',
    ];

    protected $cats = [
        'jumlah_eksampler' => 'integer'
    ];

}
