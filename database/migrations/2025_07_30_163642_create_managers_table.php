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
    Schema::create('managers', function (Blueprint $table) {
        $table->id('id_user');
        $table->string('nama_user', 100)->nullable();
        $table->string('username', 50)->nullable();
        $table->string('password', 100)->nullable();
        $table->unsignedBigInteger('level')->nullable();
        $table->timestamps();

        $table->foreign('level')->references('id_level')->on('levels')->onDelete('set null');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('managers');
    }
};
