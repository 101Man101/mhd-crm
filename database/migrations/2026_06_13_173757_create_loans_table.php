<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            // Relasi ke tabel induk nasabah
            $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
            
            // Relasi baru ke tabel master bank (dibuat nullable dulu agar di input awal tidak error)
            $table->foreignId('bank_id')->nullable()->constrained('banks')->nullOnDelete();
            
            $table->decimal('amount', 15, 2)->nullable();
            $table->enum('status', ['new', 'pending', 'process', 'completed', 'failed'])->default('new');
            
            $table->foreignId('created_by')->constrained('users');
            $table->timestamp('process_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};