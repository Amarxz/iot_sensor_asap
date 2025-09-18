<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GasReading extends Model
{
    protected $fillable = ['device_id', 'value', 'status'];

    // Menambahkan casting untuk memastikan created_at selalu dalam format datetime ISO 8601 dengan timezone
    // 'datetime:Y-m-d\TH:i:s.uP' akan memastikan format lengkap dengan microdetik dan offset/Z
    protected $casts = [
        'created_at' => 'datetime:Y-m-d\TH:i:sP', // Menggunakan format ISO 8601 dengan offset (P untuk offset, Z jika UTC)
        'updated_at' => 'datetime:Y-m-d\TH:i:sP', // Juga untuk updated_at jika Anda menggunakannya
    ];

    public function device()
    {
        return $this->belongsTo(Device::class, 'device_id', 'device_id');
    }
}
