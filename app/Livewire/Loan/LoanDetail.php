<?php

namespace App\Livewire\Loan;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Validate;
use App\Models\Loan;
use App\Models\Bank;
use App\Models\LoanDocument;

class LoanDetail extends Component
{
    use WithFileUploads;

    public Loan $loan;

    // Properti untuk Progressive Profiling
    public $nik;
    public $amount;
    public $bank_id; // Tambahkan properti untuk ID Bank

    // Properti untuk berkas susulan
    #[Validate('required|string')]
    public $document_name;

    #[Validate('required|file|mimes:pdf,jpg,jpeg,png|max:5120')]
    public $new_file;

    public $documentOptions = ['Kartu Keluarga (KK)', 'SK PNS', 'Slip Gaji', 'Buku Tabungan', 'Lainnya'];

    public function mount(Loan $loan)
    {
        $this->loan = $loan;
        $this->nik = $loan->customer->nik;
        $this->amount = $loan->amount;
        $this->bank_id = $loan->bank_id; // Ambil data awal bank jika sudah ada
    }

    public function updateFinancialData()
    {
        if (auth()->user()->hasRole('Guest')) {
            abort(403, 'Akses ditolak.');
        }

        // Tambahkan validasi untuk memastikan bank_id terdaftar di tabel master banks
        $this->validate([
            'nik' => 'required|numeric|digits:16',
            'amount' => 'required|numeric|min:1000000',
            'bank_id' => 'required|exists:banks,id', 
        ]);

        // Jalankan pembaruan data nasabah (tabel customers)
        $this->loan->customer->update(['nik' => $this->nik]);

        // Jalankan pembaruan data finansial pengajuan (tabel loans)
        $this->loan->update([
            'amount' => $this->amount,
            'bank_id' => $this->bank_id,
            'status' => $this->loan->status === 'new' ? 'pending' : $this->loan->status,
        ]);

        session()->flash('success_update', 'Data identitas, nominal, dan mitra bank berhasil dilengkapi!');
    }

    public function uploadDocument()
    {
        if (auth()->user()->hasRole('Guest')) abort(403);

        $this->validate();

        $path = $this->new_file->store('documents/extra', 'public');

        LoanDocument::create([
            'loan_id' => $this->loan->id,
            'document_name' => $this->document_name,
            'file_path' => $path,
            'is_verified' => true,
        ]);

        $this->reset(['document_name', 'new_file']);
        
        session()->flash('success', 'Dokumen pendukung berhasil ditambahkan.');
    }

    public function approveLoan()
    {
        if (!auth()->user()->hasRole(['Super User', 'Team Leader'])) {
            abort(403, 'Tidak memiliki otorisasi.');
        }

        $this->loan->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        session()->flash('success_approve', 'Pengajuan disahkan. Status diubah menjadi Completed.');
    }

    public function render()
    {
        return view('livewire.loan.loan-detail', [
            'documents' => $this->loan->documents()->latest()->get(),
            'masterBanks' => Bank::all() // Kirim semua data master bank ke view
        ]);
    }
}