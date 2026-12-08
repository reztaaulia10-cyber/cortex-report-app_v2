<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->enum('ring', ['R1', 'R2', 'R3']);
            $table->date('tanggal');
            $table->time('waktu_mulai')->nullable();
            $table->time('waktu_selesai')->nullable();
            $table->unsignedBigInteger('total_agent_connected')->default(0);
            $table->unsignedBigInteger('total_agent_disconnected')->default(0);
            $table->unsignedBigInteger('total_agent_installed')->default(0);
            $table->text('catatan')->nullable();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->timestamps();

            $table->index(['ring', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
