<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class barangmasukModel extends Model
{
    use HasFactory;
    protected $table = "barangmasuk";
    protected $primaryKey = 'barangmasuk_id';
    public $timestamps = false;
    protected $fillable = [
        'barangmasuk_nama',
        'barangmasuk_jumlah',
        'barangmasuk_tanggal',
        'barangmasuk_supplier',
    ]; 
}
