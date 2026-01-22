<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('penguruspkk', function (Blueprint $table) {
            $table->id();
            $table->string('bagian');   // POKJA I, POKJA II, SEKRETARIAT, dll
            $table->string('jabatan');  // Ketua, Sekretaris, Anggota
            $table->string('nama');
            $table->integer('urutan');  // untuk sorting
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penguruspkk');
    }
};
