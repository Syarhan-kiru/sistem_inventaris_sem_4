<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangMasuk extends Model
{
    protected $table = 'barang_masuk';
    protected $primaryKey = 'kode_bm';

    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;
    protected $fillable =   [
        'kode_bm',
        'tgl_bm',
        'bm_kode_suplier'
    ];
    public function suplier(){
    return $this->belongsTo(Suplier::class,'bm_kode_suplier','kode_suplier');
}
}
