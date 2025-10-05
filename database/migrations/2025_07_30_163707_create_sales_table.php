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
    Schema::create('sales', function (Blueprint $table) {
        $table->id('id_sales');
        $table->date('tgl_sales')->nullable();
        $table->unsignedBigInteger('id_customer')->nullable();
        $table->string('do_number', 50)->nullable();
        $table->string('status', 20)->nullable();
        $table->timestamps();

        $table->foreign('id_customer')->references('id_customer')->on('customers')->onDelete('set null');
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
