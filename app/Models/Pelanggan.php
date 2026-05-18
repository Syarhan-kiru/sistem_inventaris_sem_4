<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    protected $table = 'pelanggan';
    protected $primaryKey = 'kode_pelanggan';

    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;
    protected $fillable =   [
        'kode_pelanggan',
        'nama_pelanggan',
        'email_pelanggan',
        'nohp_pelanggan',
        'alamat_pelanggan'
    ];
}
