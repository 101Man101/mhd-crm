<?php

namespace App\Livewire\MasterData;

use Livewire\Component;
use App\Models\Bank;
use App\Models\Province;
use App\Models\City;
use App\Models\User;

class Index extends Component
{
    public function render()
    {
        // Tolak akses jika bukan Super User atau Admin (Keamanan Lapis Dua)
        if (!auth()->user()->hasRole(['Super User', 'Admin'])) {
            abort(403, 'Anda tidak memiliki otorisasi untuk mengakses Data Master.');
        }

        return view('livewire.master-data.index', [
            'totalBank' => Bank::count(),
            'totalProvinsi' => Province::count(),
            'totalKota' => City::count(),
            'totalUser' => User::count(),
        ]);
    }
}