<?php

namespace App\Livewire\Customer;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Customer;

class Index extends Component
{
    use WithPagination;

    public function render()
    {
        // Menarik data nasabah beserta relasi provinsi dan kota dari Master Data
        $customers = Customer::with(['province', 'city'])
            ->latest()
            ->paginate(10);

        return view('livewire.customer.index', [
            'customers' => $customers
        ]);
    }
}