<?php

namespace App\Http\Controllers;

use App\Models\SensorLog;
use App\Services\TelegramService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SensorController extends Controller
{
    // ===================================================
    // API: Terima data dari NodeMCU
    // POST /api/sensor/suhu
    // ===================================================
    public function store(Request $request)
    {
        // Validasi token keamanan
        if ($request->token !== config('iot.api_token')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $validated = $request->validate([
            'suhu'        => 'required|numeric|between:-50,100',
            'kelembaban'  => 'nullable|numeric|between:0,100',
            'lokasi'      => 'nullable|string|max:100',
        ]);

        // Simpan ke database
        $log = SensorLog::create($validated);

        // Cek threshold dan kirim Telegram alert
        $this->checkAndAlert($log);

        return response()->json([
            'success' => true,
            'data'    => $log,
            'message' => 'Data suhu berhasil disimpan',
        ], 201);
    }

    // ===================================================
    // Dashboard: Tampilkan halaman utama
    // GET /dashboard
    // ===================================================
    public function dashboard()
    {
        $suhuTerakhir   = SensorLog::latest()->first();
        $suhuHariIni    = SensorLog::today()->get();
        $rataRata       = SensorLog::today()->avg('suhu');
        $suhuMaks       = SensorLog::today()->max('suhu');
        $suhuMin        = SensorLog::today()->min('suhu');
        $threshold      = config('iot.suhu_threshold', 35);
        $totalAlert     = SensorLog::today()->where('alert_sent', true)->count();

        return view('dashboard', compact(
            'suhuTerakhir', 'suhuHariIni',
            'rataRata', 'suhuMaks', 'suhuMin',
            'threshold', 'totalAlert'
        ));
    }

    // ===================================================
    // AJAX: Ambil data suhu terbaru (polling realtime)
    // GET /api/sensor/latest
    // ===================================================
    public function latest()
    {
        $latest = SensorLog::latest()->first();

        return response()->json([
            'suhu'        => $latest?->suhu ?? 0,
            'kelembaban'  => $latest?->kelembaban ?? 0,
            'lokasi'      => $latest?->lokasi ?? '-',
            'waktu'       => $latest?->created_at?->format('H:i:s') ?? '-',
            'updated_at'  => $latest?->created_at?->diffForHumans() ?? '-',
            'alert_sent'  => $latest?->alert_sent ?? false,
        ]);
    }

    // ===================================================
    // AJAX: Data grafik histori (1 jam terakhir)
    // GET /api/sensor/chart
    // ===================================================
    public function chartData()
    {
        $data = SensorLog::lastHour()
            ->orderBy('created_at')
            ->get(['suhu', 'kelembaban', 'created_at']);

        return response()->json([
            'labels'     => $data->pluck('created_at')->map(fn($t) => $t->format('H:i:s')),
            'suhu'       => $data->pluck('suhu'),
            'kelembaban' => $data->pluck('kelembaban'),
        ]);
    }

    // ===================================================
    // PRIVATE: Cek threshold & kirim alert Telegram
    // ===================================================
    private function checkAndAlert(SensorLog $log): void
    {
        $threshold = config('iot.suhu_threshold', 35);

        if ($log->suhu >= $threshold && !$log->alert_sent) {
            $telegram = new TelegramService();
            $sent = $telegram->sendSuhuAlert($log);

            if ($sent) {
                $log->update(['alert_sent' => true]);
                Log::info("Alert Telegram terkirim untuk suhu {$log->suhu}°C di {$log->lokasi}");
            }
        }
    }
}

