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
        Schema::create('wishes', function (Blueprint $table) {
            $table->id();
            $table->string('nama_barang');
            $table->integer('harga');
            $table->text('link')->nullable(); // Ditambah nullable jika link opsional
            $table->string('foto')->nullable(); // Ditambah nullable supaya foto boleh kosong
            $table->string('kategori');
            $table->string('status')->default('Belum Dibeli'); // Ditambah default status
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wishes');
    }
};