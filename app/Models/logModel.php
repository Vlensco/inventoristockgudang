<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class logModel extends Model
{
    use HasFactory;

    protected $table = 'log';

    protected $fillable = [
        'id_log',
        'id_stock',
        'tipe_log',
        'tanggal',
        'jumlah_stock',
    ];

    public $timestamps = false;
}
