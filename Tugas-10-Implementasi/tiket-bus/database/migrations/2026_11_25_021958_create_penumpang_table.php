<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penumpang', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lengkap', 100);
            $table->char('nik', 16)->index();
            $table->string('no_telepon', 15);
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan']);
            $table->string('kota_domisili', 50);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penumpang');
    }
};
