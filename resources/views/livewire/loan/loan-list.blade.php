<div class="max-w-7xl mx-auto space-y-6">
    <!-- Header Tabel -->
    <div class="flex justify-between items-center bg-white/70 backdrop-blur-xl p-6 rounded-2xl border border-white shadow-sm">
        <div>
            <h2 class="text-2xl font-black bg-clip-text text-transparent bg-gradient-to-r from-gray-800 to-gray-600">Data Pengajuan</h2>
            <p class="text-sm text-gray-500 mt-1">Kelola status dan operasional dokumen nasabah.</p>
        </div>
        <a href="{{ route('pengajuan.baru') }}" wire:navigate class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-6 rounded-xl shadow-md transition-colors">
            <i class="fa-solid fa-plus mr-2"></i> Nasabah Baru
        </a>
    </div>

    <!-- Notifikasi Sukses -->
    @if (session()->has('success'))
        <div class="p-4 bg-green-50/80 backdrop-blur-sm border border-green-200 text-green-700 rounded-xl shadow-sm font-semibold text-sm">
            <i class="fa-solid fa-check-circle mr-2"></i>{{ session('success') }}
        </div>
    @endif

    <!-- Tabel Data -->
    <div class="bg-white/70 backdrop-blur-xl rounded-2xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-white overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50 border-b border-gray-100 text-xs uppercase tracking-wider text-gray-500 font-bold">
                        <th class="px-6 py-4">Nasabah & Instansi</th>
                        <th class="px-6 py-4">Nominal</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($loans as $loan)
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="px-6 py-4">
                                <!-- Pemanggilan Relasi Customer -->
                                <a href="{{ route('pengajuan.detail', $loan->id) }}" wire:navigate class="font-bold text-blue-600 hover:text-blue-800 transition-colors">
                                    {{ $loan->customer->name ?? 'Data Hilang' }} &nearr;
                                </a>
                                <p class="text-xs text-gray-500 mt-1"><i class="fa-solid fa-building mr-1"></i> {{ $loan->customer->instansi ?? '-' }}</p>
                            </td>
                            <td class="px-6 py-4 font-black text-gray-700">
                                {{ $loan->amount ? 'Rp ' . number_format($loan->amount, 0, ',', '.') : 'Belum Input' }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider 
                                    {{ $loan->status === 'new' ? 'bg-blue-100 text-blue-700' : '' }}
                                    {{ $loan->status === 'pending' ? 'bg-amber-100 text-amber-700' : '' }}
                                    {{ $loan->status === 'process' ? 'bg-indigo-100 text-indigo-700' : '' }}
                                    {{ $loan->status === 'completed' ? 'bg-green-100 text-green-700' : '' }}
                                    {{ $loan->status === 'failed' ? 'bg-red-100 text-red-700' : '' }}">
                                    {{ $loan->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @hasanyrole('Super User|Team Leader|Admin')
                                    <select wire:change="updateStatus({{ $loan->id }}, $event.target.value)" class="text-xs border-gray-200 rounded-lg focus:ring-blue-500 bg-white">
                                        <option value="new" {{ $loan->status == 'new' ? 'selected' : '' }}>New</option>
                                        <option value="pending" {{ $loan->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="process" {{ $loan->status == 'process' ? 'selected' : '' }}>Process</option>
                                        <option value="completed" {{ $loan->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                        <option value="failed" {{ $loan->status == 'failed' ? 'selected' : '' }}>Failed</option>
                                    </select>
                                @else
                                    <span class="text-[10px] text-gray-400 font-bold italic">Terkunci</span>
                                @endhasanyrole
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-10 text-center text-gray-500">
                                <i class="fa-solid fa-folder-open text-3xl mb-3 text-gray-300"></i>
                                <p class="font-semibold text-sm">Belum ada data pengajuan nasabah.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <!-- Paginasi jika diperlukan -->
        @if(method_exists($loans, 'links'))
        <div class="p-4 border-t border-gray-100">
            {{ $loans->links() }}
        </div>
        @endif
    </div>
</div>