<div class="max-w-7xl mx-auto space-y-6">
    <div class="bg-white/70 backdrop-blur-xl p-6 rounded-3xl border border-white shadow-[0_8px_30px_rgb(0,0,0,0.04)] flex justify-between items-center mt-6">
        <div>
            <h2 class="text-2xl font-black bg-clip-text text-transparent bg-gradient-to-r from-gray-800 to-gray-600">Direktori Nasabah</h2>
            <p class="text-sm text-gray-500 mt-1">Daftar lengkap profil dan kontak nasabah PT. MHD.</p>
        </div>
        <a href="{{ route('pengajuan.baru') }}" wire:navigate class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-5 rounded-xl transition-colors shadow-sm flex items-center gap-2">
            <i class="fa-solid fa-user-plus"></i> Nasabah Baru
        </a>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto p-6">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-[10px] uppercase tracking-widest text-gray-400 font-black border-b border-gray-100">
                        <th class="pb-3">Profil Nasabah</th>
                        <th class="pb-3">Instansi / Pekerjaan</th>
                        <th class="pb-3">Domisili Wilayah</th>
                        <th class="pb-3">Tanggal Bergabung</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($customers as $customer)
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="py-4">
                                <p class="font-bold text-gray-800 text-sm">{{ $customer->name }}</p>
                                <p class="text-xs text-gray-500 mt-0.5"><i class="fa-solid fa-id-card mr-1 text-gray-300"></i> {{ $customer->nik ?? 'NIK Kosong' }}</p>
                            </td>
                            <td class="py-4">
                                <span class="text-sm font-semibold text-gray-700 bg-gray-100 px-3 py-1 rounded-lg">{{ $customer->instansi }}</span>
                            </td>
                            <td class="py-4">
                                <p class="text-sm font-bold text-gray-700">{{ $customer->city->name ?? '-' }}</p>
                                <p class="text-[10px] font-bold text-blue-500 tracking-wider uppercase mt-0.5">{{ $customer->province->name ?? '-' }}</p>
                            </td>
                            <td class="py-4">
                                <p class="text-sm text-gray-700 font-semibold">{{ $customer->created_at->format('d M Y') }}</p>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-10 text-center text-gray-500">
                                <i class="fa-solid fa-users-slash text-3xl mb-2 text-gray-300"></i>
                                <p class="text-sm font-semibold">Belum ada data nasabah terdaftar.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            
            <div class="mt-4">
                {{ $customers->links() }}
            </div>
        </div>
    </div>
</div>