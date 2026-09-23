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
    Schema::create('antreans', function (Blueprint $table) {
        $table->id();

        $table->string('id_pelanggan');
        $table->string('nama');
        $table->string('telepon')->nullable();
        $table->text('alamat')->nullable();

        $table->string('keperluan');
        $table->string('kode_layanan', 1);

        $table->text('keterangan')->nullable();

        $table->unsignedInteger('nomor_urut');
        $table->string('nomor_antrean');

        $table->string('status')->default('Menunggu');

        $table->date('tanggal_antrean');

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('antreans');
    }
};
