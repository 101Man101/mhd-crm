<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Loan;
use Livewire\Attributes\Url;
use Livewire\Attributes\Computed;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;

class DashboardAnalytics extends Component
{
    use WithPagination;

    // Filter otomatis tersinkronisasi dengan URL browser
    #[Url(history: true)]
    public $statusFilter = 'new';
    
    #[Url]
    public $dateRange = 'this_month';

    public function setStatus($status)
    {
        $this->statusFilter = $status;
        $this->resetPage();
    }

    private function baseQuery()
    {
        $query = Loan::query()->with('creator');

        if ($this->dateRange === 'this_month') {
            $query->whereMonth('created_at', now()->month);
        } elseif ($this->dateRange === 'today') {
            $query->whereDate('created_at', today());
        }

        return $query;
    }

    #[Computed]
    public function tabCounts()
    {
        return $this->baseQuery()
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();
    }

    #[Computed]
    public function loansData()
    {
        return $this->baseQuery()
            ->where('status', $this->statusFilter)
            ->latest()
            ->paginate(10);
    }

    public function render()
    {
        return view('livewire.dashboard-analytics');
    }
}