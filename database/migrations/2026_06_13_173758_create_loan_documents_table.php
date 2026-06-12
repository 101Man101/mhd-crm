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
        Schema::create('loan_documents', function (Blueprint $table) {
            $table->id();
            // Relasi ke tabel loans
            $table->foreignId('loan_id')->constrained()->cascadeOnDelete(); 
            
            $table->string('document_name'); // Contoh: 'KTP', 'KK', 'SK_PNS'
            $table->string('file_path'); // Path penyimpanan file
            $table->boolean('is_verified')->default(false); // Status ceklis dokumen
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loan_documents');
    }
};
