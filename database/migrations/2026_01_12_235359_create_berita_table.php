<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('berita', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->text('ringkasan')->nullable();
            $table->longText('konten');
            $table->string('gambar')->nullable();

            $table->unsignedBigInteger('kategori_id');

            $table->string('penulis');
            $table->enum('status', ['draft', 'publish'])->default('draft');
            $table->dateTime('tanggal_publish')->nullable();
            $table->integer('views')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('kategori_id')
                ->references('id')
                ->on('kategori')
                ->onDelete('cascade');
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('berita');
    }
};
