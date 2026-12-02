<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kos extends Model
{
   protected $table = 'kos'; 

   protected $fillable = [
    'tipe_kamar',
    'ukuran_kamar',
    'harga',
    'fasilitas',
   ];

   public $timestamps = false;

}
