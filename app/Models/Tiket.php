<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Tiket extends Model
{
    use HasFactory;
    protected $fillable = [
        'kode_tiket', 
        'user_id',
        'stasiun_asal', 
        'stasiun_tujuan', 
        'harga', 
        'metode_pembayaran', 
        'batch_id'
    ];
    public static function generateKode()
    {
        return 'LRT-KAI-' . strtoupper(Str::random(5));
    }
    public static function getHarga($tujuan)
    {
        if (str_contains(strtoupper($tujuan), 'BANDARA')) {
            return 10000;
        }
        return 5000;
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
