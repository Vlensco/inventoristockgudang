<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class supplierModel extends Model
{
    use HasFactory;
    protected $table = "supplier";
    protected $primaryKey = 'supplier_id';
    public $timestamps = false;
    protected $fillable = [
        'supplier_nama',
        'supplier_alamat',
        'supplier_notelp',
    ]; 
}
