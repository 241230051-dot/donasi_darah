<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Drop tabel lama jika ada, buat ulang dengan struktur baru
        Schema::dropIfExists('donors');

        Schema::create('donors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('nama');
            $table->string('no_hp');
            $table->enum('golongan_darah', ['A', 'B', 'AB', 'O']);
            $table->enum('rhesus', ['+', '-']);
            $table->string('kota');
            $table->integer('umur');
            $table->enum('status', ['tersedia', 'tidak_tersedia'])->default('tersedia');
            $table->string('rumah_sakit');        // nama rumah sakit tempat donor
            $table->string('alamat_rs');          // alamat rumah sakit
            $table->string('jadwal_donor');       // contoh: Senin-Jumat 08.00-12.00
            $table->text('keterangan')->nullable();
            $table->date('terakhir_donor')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donors');
    }
};
