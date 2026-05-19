<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donor extends Model
{
    use HasFactory;

    protected $table = 'donors';

    protected $fillable = [
        'nama',
        'no_hp',
        'golongan_darah',
        'rhesus',
        'kota',
        'umur',
        'status',
        'keterangan',
        'terakhir_donor',
    ];
}
