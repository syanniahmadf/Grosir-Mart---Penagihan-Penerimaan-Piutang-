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
        Schema::create('piutangs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('konsumen_id')->constrained('konsumens')->cascadeOnDelete();
            $table->string('no_invoice');
            $table->decimal('total_piutang', 15, 2);
            $table->decimal('sisa_piutang', 15, 2);
            $table->date('tanggal_jatuh_tempo');
            $table->enum('status', ['Belum Lunas', 'Cicilan', 'Lunas'])->default('Belum Lunas');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('piutangs');
    }
};
