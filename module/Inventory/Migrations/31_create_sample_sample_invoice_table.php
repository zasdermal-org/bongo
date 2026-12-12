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
        Schema::create('sample_sample_invoice', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('sample_id');
            $table->unsignedBigInteger('sample_invoice_id');
            $table->timestamps();
            $table->foreign('sample_id')->references('id')->on('samples')->onDelete('cascade');
            $table->foreign('sample_invoice_id')->references('id')->on('sample_invoices')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sample_sample_invoice');
    }
};
