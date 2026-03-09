<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('sensor_logs', function (Blueprint $table) {
            $table->id();
            $table->float('suhu');           // nilai suhu dalam Celsius
            $table->float('kelembaban')->nullable(); // opsional
            $table->string('lokasi')->default('Ruangan Utama');
            $table->boolean('alert_sent')->default(false); // sudah kirim Telegram?
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sensor_logs');
    }
};
