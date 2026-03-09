<?php

return [
    // Token keamanan API (bebas isi, harus sama di NodeMCU)
    'api_token' => env('IOT_API_TOKEN', 'isi_token_rahasia_disini'),

    // Telegram Bot
    'telegram_token'   => env('TELEGRAM_BOT_TOKEN', ''),
    'telegram_chat_id' => env('TELEGRAM_CHAT_ID', ''),

    // Threshold suhu untuk alert (derajat Celsius)
    'suhu_threshold' => env('SUHU_THRESHOLD', 35),
];
