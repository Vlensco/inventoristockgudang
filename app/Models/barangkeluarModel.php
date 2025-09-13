<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class barangkeluarModel extends Model
{
    use HasFactory;
    protected $table = "barangkeluar";
    protected $primaryKey = 'barangkeluar_id';
    public $timestamps = false;
    protected $fillable = [
        'barangkeluar_nama',
        'barangkeluar_jumlah',
        'barangkeluar_tanggal',
        'barangkeluar_customer',
    ]; 
}
