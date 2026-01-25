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
        Schema::create('kendaraans', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 10);
            $table->string('merk', 10);
            $table->year('tahun_pembuatan');
            $table->date('tanggal_pembelian'); // Kolom 'tanggal_lahir' dengan tipe DATE
            $table->enum('jenis', ['mobil', 'motor']); // Kolom 'jenis_kelamin' dengan tipe ENUM
            $table->enum('kondisi', ['baru', 'bekas']); // Kolom 'jenis_kelamin' dengan tipe ENUM
            $table->string('deskripsi'); // Kolom 'alamat' dengan tipe VARCHAR
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kendaraans');
    }
};
