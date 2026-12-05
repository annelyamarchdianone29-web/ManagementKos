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
        Schema::create('t_assign_penghuni', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penghuni_id')->constrained('m_penghuni')->cascadeOnDelete();
            $table->foreignId('kamar_id')->nullable()->constrained('m_kamar')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_assign_penghuni');
    }
};
