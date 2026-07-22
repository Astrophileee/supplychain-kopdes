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
        Schema::create('hasil_panens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_petani')->constrained('petanis')->onDelete('cascade');
            $table->string('nama_komoditas');
            $table->integer('jumlah_stok');
            $table->date('tanggal_masuk');
            $table->string('kualitas');
            $table->string('label_prioritas')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hasil_panens');
    }
};
