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
    Schema::create('customers', function (Blueprint $table) {
        $table->id('id_customer');
        $table->string('nama_customer', 100)->nullable();
        $table->text('alamat')->nullable();
        $table->string('telp', 20)->nullable();
        $table->string('fax', 20)->nullable();
        $table->string('email', 100)->nullable();
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
