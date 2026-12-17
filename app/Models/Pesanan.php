<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $table = 'pesanan';

    protected $fillable = [
        'user_id',
        'nama',
        'alamat',
        'telepon',
        'pembayaran',
        'total',
        'status',
    ];

    public function items()
    {
        return $this->hasMany(PesananItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
