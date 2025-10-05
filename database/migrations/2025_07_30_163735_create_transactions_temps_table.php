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
    Schema::create('transaction_temps', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('id_transaction')->nullable();
        $table->unsignedBigInteger('id_item')->nullable();
        $table->integer('quantity')->nullable();
        $table->decimal('price', 12, 2)->nullable();
        $table->decimal('amount', 12, 2)->nullable();
        $table->string('session_id', 100)->nullable();
        $table->text('remark')->nullable();
        $table->timestamps();

        $table->foreign('id_item')->references('id_item')->on('items')->onDelete('set null');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions_temps');
    }
};
