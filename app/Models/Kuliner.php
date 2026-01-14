<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Kuliner extends Model
{
    use HasFactory;
    protected $fillable = [
    'judul',
    'deskripsi',
    'foto',
    'lokasi'
];

}
