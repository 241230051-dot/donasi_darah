<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donor extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nama',
        'no_hp',
        'golongan_darah',
        'rhesus',
        'kota',
        'umur',
        'status',
        'rumah_sakit',
        'alamat_rs',
        'jadwal_donor',
        'keterangan',
        'terakhir_donor',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
