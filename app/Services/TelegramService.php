<?php

namespace App\Services;

use App\Models\SensorLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TelegramService
{
    protected string $token;
    protected string $chatId;

    public function __construct()
    {
        $this->token  = config('iot.telegram_token');
        $this->chatId = config('iot.telegram_chat_id');
    }

    /**
     * Kirim pesan teks ke Telegram.
     */
    public function sendMessage(string $text, string $parseMode = 'Markdown'): bool
    {
        if (empty($this->token) || empty($this->chatId)) {
            Log::warning('Telegram: token atau chat_id belum dikonfigurasi di .env');
            return false;
        }

        try {
            $response = Http::post(
                "https://api.telegram.org/bot{$this->token}/sendMessage",
                [
                    'chat_id'    => $this->chatId,
                    'text'       => $text,
                    'parse_mode' => $parseMode,
                ]
            );

            if ($response->successful()) {
                Log::info('Telegram: pesan berhasil dikirim');
                return true;
            }

            Log::error('Telegram: gagal kirim pesan', [
                'status' => $response->status(),
                'body'   => $response->body(),
            ]);
            return false;

        } catch (\Exception $e) {
            Log::error('Telegram: exception saat kirim pesan — ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Kirim alert suhu tinggi ke Telegram.
     */
    public function sendSuhuAlert(SensorLog $log): bool
    {
        $threshold = config('iot.suhu_threshold', 35);

        $pesan = sprintf(
            "⚠️ *ALERT SUHU TINGGI!*\n\n"
            . "🌡 Suhu: *%.1f°C*\n"
            . "💧 Kelembaban: *%.1f%%*\n"
            . "📍 Lokasi: %s\n"
            . "🕐 Waktu: %s\n\n"
            . "Suhu melebihi batas *%d°C*!\n"
            . "Segera periksa kondisi ruangan.",
            $log->suhu,
            $log->kelembaban ?? 0,
            $log->lokasi ?? '-',
            $log->created_at->format('d/m/Y H:i:s'),
            $threshold
        );

        return $this->sendMessage($pesan);
    }
}
