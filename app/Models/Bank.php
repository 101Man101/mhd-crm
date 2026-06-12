<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bank extends Model
{
    protected $fillable = ['code', 'name'];

    // 1 Bank bisa menangani banyak Pengajuan Pinjaman
    public function loans()
    {
        return $this->hasMany(Loan::class);
    }
}