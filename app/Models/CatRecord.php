<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatRecord extends Model
{
    use HasFactory;
    protected $fillable = [
        'record_date','nama_kucing','jenis_kelamin','cuaca','waktu'
    ];

}
