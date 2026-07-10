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
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique(); // PARTNAME divalidasi sebagai kode (unique)
            $table->string('name_part'); // NAMEPART (ex: Oil Hidrolik)
            $table->string('brand'); // BRAND
            $table->integer('stok')->default(0); // QTY diletakkan sebagai stok akhir di tabel ini
            $table->string('satuan'); // SATUAN / SAT (ex: Liter)
            $table->integer('min_stok')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
