<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mahasiswas', function (Blueprint $table) {
            $table->id();
            $table->char('nim', 11); // Kolom 'nim' dengan tipe CHAR(11)
            $table->string('nama', 255); // Kolom 'nama' dengan tipe VARCHAR(255)
            $table->enum('jenis_kelamin', ['L', 'P']); // Kolom 'jenis_kelamin' dengan tipe ENUM
            $table->date('tanggal_lahir'); // Kolom 'tanggal_lahir' dengan tipe DATE
            $table->string('alamat'); // Kolom 'alamat' dengan tipe VARCHAR
            $table->string('jurusan'); // Kolom 'jurusan' dengan tipe VARCHAR
            $table->decimal('ipk', 3, 2)->default(1.00); // Kolom 'ipk' dengan tipe DECIMAL(3, 2) dan default 1.00
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mahasiswas');
    }
};
