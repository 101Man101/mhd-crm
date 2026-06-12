<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
   protected $fillable = [
        'name', 'nik', 'instansi', 'province_id', 'city_id', 'kecamatan', 'kelurahan', 'created_by'
    ];

    public function province() { return $this->belongsTo(Province::class); }
    public function city() { return $this->belongsTo(City::class); }

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }
    
}
