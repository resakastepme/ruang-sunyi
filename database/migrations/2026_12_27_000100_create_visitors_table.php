<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Log kunjungan halaman depan: satu baris per halaman yang dibuka.
        Schema::create('visitors', function (Blueprint $table) {
            $table->id();
            $table->string('ip', 45);                 // cukup untuk IPv4 & IPv6
            $table->string('page');                   // path halaman, mis. "/profile"
            $table->string('location')->nullable();   // perkiraan dari IP, mis. "Bandung, Indonesia"
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visitors');
    }
};
