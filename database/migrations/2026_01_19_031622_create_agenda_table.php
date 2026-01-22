<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('agenda', function (Blueprint $table) {
            $table->id();

            // ================= DATA UTAMA =================
            $table->string('judul');
            $table->text('deskripsi')->nullable();

            // ================= TANGGAL =================
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai')->nullable();

            // ================= INFO TAMBAHAN =================
            $table->string('lokasi')->nullable();

            // ================= STATUS =================
            $table->enum('status', ['draft', 'publish'])->default('publish');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agenda');
    }
};
