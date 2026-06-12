<?php

namespace App\Livewire\Loan;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Validate;
use App\Models\Customer;
use App\Models\LoanDocument;
use App\Models\Province;
use App\Models\City;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CreateLoan extends Component
{
    use WithFileUploads; // Wajib untuk fitur unggah file

    #[Validate('required|min:3|max:255')]
    public $customer_name;

    #[Validate('required|string|max:255')]
    public $instansi;

    // INI VARIABEL YANG MEMICU ERROR JIKA HILANG
    #[Validate('required|image|max:2048')]
    public $ktp_file;

    #[Validate('required')]
    public $province_id = '';

    #[Validate('required')]
    public $city_id = '';

    #[Validate('required|string|max:255')]
    public $kecamatan = '';

    #[Validate('required|string|max:255')]
    public $kelurahan = '';

    public $daftarKota = [];

    // Trigger otomatis saat dropdown Provinsi dipilih
    public function updatedProvinceId($value)
    {
        $this->daftarKota = City::where('province_id', $value)->get();
        $this->city_id = ''; 
    }

    public function save()
    {
        $this->validate();

        DB::transaction(function () {
            // 1. Simpan Nasabah
            $customer = Customer::create([
                'name' => $this->customer_name,
                'instansi' => $this->instansi,
                'province_id' => $this->province_id,
                'city_id' => $this->city_id,
                'kecamatan' => $this->kecamatan,
                'kelurahan' => $this->kelurahan,
                'created_by' => Auth::id(),
            ]);

            // 2. Simpan Pengajuan
            $loan = $customer->loans()->create([
                'status' => 'new',
                'created_by' => Auth::id(),
            ]);

            // 3. Simpan File KTP
            $ktpPath = $this->ktp_file->store('documents/ktp', 'public');

            // 4. Catat ke Tabel Dokumen
            LoanDocument::create([
                'loan_id' => $loan->id,
                'document_name' => 'KTP',
                'file_path' => $ktpPath,
                'is_verified' => false,
            ]);
        });

        session()->flash('success', 'Data prospek berhasil dibuat menggunakan Master Data Wilayah!');
        return $this->redirectRoute('pengajuan.daftar', navigate: true);
    }

    public function render()
    {
        return view('livewire.loan.create-loan', [
            'daftarProvinsi' => Province::all() // Kirim master provinsi ke tampilan
        ]);
    }
}