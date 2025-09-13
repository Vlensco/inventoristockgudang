<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class stockgudangModel extends Model
{
    use HasFactory;

    protected $table = 'stockgudang';

    protected $fillable = [
        'nama_stock',
        'stock_kategori',
        'jumlah_stock',
    ];

    public $timestamps = false;
}
