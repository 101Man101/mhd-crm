<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LoanDocument extends Model
{
    protected $fillable = [
        'loan_id', 'document_name', 'file_path', 'is_verified'
    ];

    protected $casts = [
        'is_verified' => 'boolean',
    ];

    // Relasi balik ke Pengajuan
    public function loan(): BelongsTo
    {
        return $this->belongsTo(Loan::class);
    }
}