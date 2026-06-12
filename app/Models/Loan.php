<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Loan extends Model
{
    use LogsActivity;

    protected $fillable = ['customer_id', 'amount', 'status', 'created_by', 'process_at', 'completed_at'];

    // Pengajuan ini MILIK 1 Nasabah
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function documents()
    {
        return $this->hasMany(LoanDocument::class);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['status', 'amount']) 
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}