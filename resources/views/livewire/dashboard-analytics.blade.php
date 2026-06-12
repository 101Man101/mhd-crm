<div class="p-6 bg-gray-50 min-h-screen">
    
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-gray-800">Analitik Pengajuan PT. MHD</h1>
            <p class="text-sm text-gray-500">Pantau performa dokumen dan efisiensi kerja SLA.</p>
        </div>
        
        <div class="flex gap-2 bg-white p-1.5 rounded-lg shadow-sm border border-gray-200">
            <button wire:click="$set('dateRange', 'today')" class="px-4 py-2 text-sm font-semibold rounded-md {{ $dateRange == 'today' ? 'bg-blue-600 text-white' : 'text-gray-600 hover:bg-gray-100' }}">
                Hari Ini
            </button>
            <button wire:click="$set('dateRange', 'this_month')" class="px-4 py-2 text-sm font-semibold rounded-md {{ $dateRange == 'this_month' ? 'bg-blue-600 text-white' : 'text-gray-600 hover:bg-gray-100' }}">
                Bulan Ini
            </button>
            <button wire:click="$set('dateRange', 'all_time')" class="px-4 py-2 text-sm font-semibold rounded-md {{ $dateRange == 'all_time' ? 'bg-blue-600 text-white' : 'text-gray-600 hover:bg-gray-100' }}">
                Semua Waktu
            </button>
        </div>
    </div>

    <div class="bg-white rounded-t-xl border-b border-gray-200 px-6 pt-4">
        <nav class="flex space-x-6 overflow-x-auto" aria-label="Tabs">
            @php
                $tabs = [
                    'new' => ['label' => 'New', 'color' => 'blue'],
                    'pending' => ['label' => 'Pending', 'color' => 'amber'],
                    'process' => ['label' => 'In Process', 'color' => 'indigo'],
                    'completed' => ['label' => 'Completed', 'color' => 'green'],
                    'failed' => ['label' => 'Failed', 'color' => 'red'],
                ];
            @endphp

            @foreach($tabs as $key => $tab)
                <button wire:click="setStatus('{{ $key }}')" 
                    class="flex items-center gap-2 py-4 px-1 border-b-2 font-medium text-sm whitespace-nowrap transition-colors
                    {{ $statusFilter === $key ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    {{ $tab['label'] }}
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $statusFilter === $key ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-700' }}">
                        {{ $this->tabCounts[$key] ?? 0 }}
                    </span>
                </button>
            @endforeach
        </nav>
    </div>

    <div class="bg-white shadow-sm border border-t-0 border-gray-200 rounded-b-xl overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nasabah / NIK</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nominal</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Wilayah</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">PIC</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Durasi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($this->loansData as $loan)
                    @php
                        $isOverdue = $loan->status === 'process' && $loan->process_at && $loan->process_at->diffInDays(now()) > 5;
                    @endphp
                    
                    <tr class="hover:bg-gray-50 transition-colors {{ $isOverdue ? 'bg-red-50' : '' }}">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-bold text-gray-900">{{ $loan->customer_name }}</div>
                            <div class="text-xs text-gray-500">{{ $loan->nik }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            Rp {{ number_format($loan->amount, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $loan->wilayah }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $loan->creator->name ?? 'System' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            @if($loan->status === 'new' || $loan->status === 'pending')
                                {{ $loan->created_at->diffForHumans() }}
                            @elseif($loan->status === 'process')
                                @if($isOverdue)
                                    <span class="text-red-600 font-bold">⚠️ {{ $loan->process_at->diffInDays(now()) }} Hari (SLA Overdue)</span>
                                @else
                                    {{ $loan->process_at->diffInDays(now()) }} Hari di Bank
                                @endif
                            @else
                                <span class="text-green-600 font-medium">Selesai</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-gray-500">
                            Tidak ada pengajuan pada periode ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        
        <div class="px-6 py-3 bg-gray-50 border-t border-gray-200">
            {{ $this->loansData->links() }}
        </div>
    </div>
</div>