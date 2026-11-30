<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Pemilik: P2
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transport_fees', function (Blueprint $table) {
            $table->id();
            $table->string('area');                   // contoh: "5-10 km dari lokasi MUA"
            $table->unsignedInteger('fee');           // dalam rupiah
            $table->string('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transport_fees');
    }
};
