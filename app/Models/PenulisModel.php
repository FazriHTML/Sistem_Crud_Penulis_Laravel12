<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenulisModel extends Model
{
    protected $table = 'penulis';
    protected $primaryKey = 'id_penulis';
    
    protected $fillable = [
        'nama_penulis',
        'email',
        'nomor_wa',
        'create_at',
        'update_at',
    ];
    
    public $timestamps = false;
    
    protected $casts = [
        'create_at' => 'datetime',
        'update_at' => 'datetime',
    ];
}