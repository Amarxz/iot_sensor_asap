<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\GasReading;
use App\Http\Resources\GasReadingResource;
use App\Models\Device; // Import Device Model jika belum

class GasReadingController extends Controller
{
    /**
     * Mengambil daftar pembacaan gas dengan filter paginasi, waktu, dan perangkat.
     * Juga mengembalikan daftar ID perangkat unik untuk filter di frontend.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        $query = GasReading::latest(); // Mulai query, default urutkan terbaru

        // 1. Filter Waktu (time_filter)
        $timeFilter = $request->input('time_filter', '24h'); // Default: 24 jam terakhir
        $startDate = null;

        switch ($timeFilter) {
            case '24h':
                $startDate = now()->subHours(24);
                break;
            case '7d':
                $startDate = now()->subDays(7);
                break;
            case '30d':
                $startDate = now()->subDays(30);
                break;
            // Tambahkan 'all' jika Anda ingin opsi untuk menampilkan semua data
            case 'all':
                $startDate = null; // Tidak ada batasan waktu
                break;
            default:
                // Jika filter tidak valid, fallback ke default 24 jam
                $startDate = now()->subHours(24);
                break;
        }

        if ($startDate) {
            $query->where('created_at', '>=', $startDate);
        }

        // 2. Filter Berdasarkan Device ID (device_id)
        $deviceId = $request->input('device_id');
        if (!empty($deviceId)) { // Pastikan device_id tidak kosong
            $query->where('device_id', $deviceId);
        }

        // 3. Paginasi (per_page)
        $perPage = $request->input('per_page', 10); // Ambil dari request, default 10
        // Pastikan perPage adalah angka dan dalam rentang yang wajar (misal, max 100)
        $perPage = max(1, min(100, (int)$perPage));

        $data = $query->paginate($perPage);

        // Ambil daftar ID perangkat unik untuk mengisi dropdown filter di frontend
        // Ini bisa dioptimalkan dengan caching atau tabel terpisah jika jumlah perangkat sangat banyak
        $uniqueDeviceIds = GasReading::select('device_id')
            ->distinct()
            ->pluck('device_id')
            ->sort() // Urutkan untuk tampilan yang lebih baik
            ->values(); // Konversi ke array berindeks numerik untuk JSON

        // Mengembalikan koleksi resource dengan tambahan data 'devices'
        return (GasReadingResource::collection($data))
            ->additional([
                'devices' => $uniqueDeviceIds,
            ])
            ->response();
    }

    /**
     * Menampilkan satu pembacaan gas tertentu berdasarkan ID.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        $reading = GasReading::findOrFail($id);
        return new GasReadingResource($reading);
    }

    /**
     * Menyimpan pembacaan gas baru. Status ditentukan secara otomatis berdasarkan nilai.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'device_id' => 'required|string',
            'value' => 'required|integer|min:0', // Tambahkan validasi min:0
            // 'status' tidak lagi divalidasi karena akan ditentukan di backend
        ]);

        $value = $request->input('value');
        $status = $this->determineGasStatus($value); // Tentukan status otomatis

        $reading = GasReading::create([
            'device_id' => $request->input('device_id'),
            'value' => $value,
            'status' => $status, // Set status yang sudah ditentukan
        ]);

        return response()->json([
            'message' => 'Data berhasil disimpan',
            'data' => new GasReadingResource($reading)
        ], 201);
    }

    /**
     * Memperbarui pembacaan gas yang ada. Status diperbarui jika nilai berubah.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id)
    {
        $reading = GasReading::findOrFail($id);

        $request->validate([
            'device_id' => 'sometimes|string',
            'value' => 'sometimes|integer|min:0', // Tambahkan validasi min:0
            'status' => 'sometimes|in:low,medium,high', // Tetap izinkan jika ingin override manual
        ]);

        $updateData = $request->only(['device_id', 'value']);

        // Jika 'value' di-update, tentukan ulang statusnya
        if ($request->has('value')) {
            $updateData['status'] = $this->determineGasStatus($request->input('value'));
        } elseif ($request->has('status')) {
            // Jika 'value' tidak di-update tapi 'status' dikirim, gunakan status yang dikirim
            $updateData['status'] = $request->input('status');
        }

        $reading->update($updateData);

        return response()->json([
            'message' => 'Data berhasil diperbarui',
            'data' => new GasReadingResource($reading)
        ]);
    }

    /**
     * Menghapus satu pembacaan gas berdasarkan ID.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        $reading = GasReading::findOrFail($id);
        $reading->delete();

        return response()->json([
            'message' => 'Data berhasil dihapus'
        ]);
    }

    /**
     * Helper function untuk menentukan status gas (low, medium, high) berdasarkan nilai.
     * Sesuaikan threshold ini sesuai dengan logika bisnis Anda.
     *
     * @param int $value
     * @return string
     */
    private function determineGasStatus($value)
    {
        $thresholds = [
            'low' => 800,   // PPM di bawah atau sama dengan 1000 dianggap 'low' (AMAN)
            'medium' => 850, // PPM di atas 1000 dan di bawah atau sama dengan 2000 dianggap 'medium' (WASPADA)
            'high' => 850  // PPM di atas 2000 dianggap 'high' (BAHAYA)
        ];

        if ($value > $thresholds['high']) { // Jika nilai > 2000
            return 'high';
        } elseif ($value > $thresholds['low']) { // Jika nilai > 1000 (dan <= 2000)
            return 'medium';
        } else { // Jika nilai <= 1000
            return 'low';
        }
    }
}
