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
    Schema::create('identitas', function (Blueprint $table) {
        $table->id('id_identitas');
        $table->string('nama_identitas', 100)->nullable();
        $table->string('badan_hukum', 100)->nullable();
        $table->string('npwp', 30)->nullable();
        $table->string('url', 100)->nullable();
        $table->text('alamat')->nullable();
        $table->string('telp', 20)->nullable();
        $table->string('fax', 20)->nullable();
        $table->string('rekening', 50)->nullable();
        $table->string('foto', 255)->nullable();
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('identitas');
    }
};
