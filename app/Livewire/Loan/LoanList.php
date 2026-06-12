<?php

namespace App\Livewire\Loan;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Loan;

class LoanList extends Component
{
    use WithPagination;

    public function updateStatus($loanId, $newStatus)
{
    // Proteksi Keamanan: Jika user adalah Guest, batalkan proses dan tampilkan error
    if (auth()->user()->hasRole('Guest')) {
        abort(403, 'Gagal: Peran Guest tidak diizinkan mengubah status data.');
    }

    $loan = Loan::findOrFail($loanId);
    $loan->status = $newStatus;

    if ($newStatus === 'process') {
        $loan->process_at = now();
    } elseif (in_array($newStatus, ['completed', 'failed'])) {
        $loan->completed_at = now();
    }

    $loan->save();

    session()->flash('success', 'Status dokumen nasabah ' . $loan->customer_name . ' diperbarui.');
}

    public function render()
    {
        $loans = Loan::with('creator')->latest()->paginate(10);

        return view('livewire.loan.loan-list', compact('loans'));
    }
}