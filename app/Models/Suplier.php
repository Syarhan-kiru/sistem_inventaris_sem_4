<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Suplier extends Model
{
    protected $table = 'suplier';
    protected $primaryKey = 'kode_suplier';

    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;
    protected $fillable =   [
        'kode_suplier',
        'nama_suplier',
        'email_suplier',
        'nohp_suplier',
        'alamat_suplier'
    ];
}
