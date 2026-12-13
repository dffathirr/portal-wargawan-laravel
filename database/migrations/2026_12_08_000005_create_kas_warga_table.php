<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kas_warga', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lokasi_id')->constrained('lokasi')->restrictOnDelete();
            $table->string('kategori', 50);
            $table->enum('jenis_transaksi', ['masuk', 'keluar']);
            $table->decimal('nominal', 12, 2);
            $table->string('keterangan', 255)->nullable();
            $table->dateTime('tgl_transaksi');
            $table->foreignId('created_by')->nullable()->constrained('user')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kas_warga');
    }
};
