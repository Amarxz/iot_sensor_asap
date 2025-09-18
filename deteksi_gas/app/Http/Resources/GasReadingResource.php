<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GasReadingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'device_id' => $this->device_id,
            'value' => $this->value,
            'status' => $this->status,
            // Mengubah toDateTimeString() menjadi toIso8601String()
            // Ini akan memastikan timestamp menyertakan informasi zona waktu (misalnya, "2025-06-19T10:29:05.000000Z")
            'created_at' => $this->created_at->toIso8601String(),
            'updated_at' => $this->updated_at->toIso8601String(), // Juga perbarui updated_at untuk konsistensi
        ];
    }
}
