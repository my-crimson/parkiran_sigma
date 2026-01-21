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
        Schema::create('tarif_parkirs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tipe_kendaraan_id')->constrained('tipe_kendaraans')->onDelete('cascade');
            $table->decimal('harga_per_jam', 10, 2);
            $table->decimal('diskon_member', 5, 2)->default(0); // Percentage or amount? Prompt says "Terapkan diskon jika member". Assuming % or raw logic. Let's make it decimal.
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tarif_parkirs');
    }
};
