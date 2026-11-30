<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Pemilik: P5 (dipakai juga oleh P6 untuk kelola booking admin + kalender)
// Kalender membaca baris dengan status = 'confirmed', tidak ada tabel jadwal terpisah.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            // nullable: booking manual dari admin (telepon/langsung) tidak punya akun user
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');                          // nama pemesan
            $table->date('event_date');                      // tanggal pelaksanaan
            $table->time('event_time');                      // jam mulai
            $table->string('location');                      // tempat pelaksanaan
            $table->foreignId('service_id')->constrained()->restrictOnDelete(); // jenis makeup
            $table->text('notes')->nullable();               // catatan tambahan
            $table->string('status', 10)->default('pending'); // pending | confirmed | rejected
            $table->timestamps();

            $table->index(['event_date', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
