<div class="max-w-7xl mx-auto space-y-6">
    
    <div class="flex items-center justify-between">
        <a href="{{ route('pengajuan.daftar') }}" wire:navigate class="text-sm font-bold text-gray-500 hover:text-blue-600 flex items-center gap-2 transition-colors">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar
        </a>
        <span class="px-4 py-1.5 rounded-full text-xs font-black uppercase tracking-widest border {{ 
            $loan->status === 'completed' ? 'bg-green-100 border-green-200 text-green-700' : 
            ($loan->status === 'process' ? 'bg-indigo-100 border-indigo-200 text-indigo-700' : 'bg-blue-100 border-blue-200 text-blue-700') 
        }}">
            STATUS: {{ $loan->status }}
        </span>
    </div>

    @if (session()->has('success_update'))
        <div class="p-4 bg-green-50/80 backdrop-blur-sm border border-green-200 text-green-700 rounded-xl shadow-sm font-semibold text-sm">
            <i class="fa-solid fa-check-circle mr-2"></i>{{ session('success_update') }}
        </div>
    @endif
    @if (session()->has('success_approve'))
        <div class="p-4 bg-indigo-50/80 backdrop-blur-sm border border-indigo-200 text-indigo-700 rounded-xl shadow-sm font-semibold text-sm">
            <i class="fa-solid fa-award mr-2"></i>{{ session('success_approve') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div class="space-y-6 lg:col-span-1">
            
            <div class="bg-white/70 backdrop-blur-xl p-6 rounded-2xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-white">
                <h3 class="text-lg font-black text-gray-800 border-b border-gray-100 pb-3 mb-4">Profil Nasabah</h3>
                <div class="space-y-4">
                    <div>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Nama Lengkap</p>
                        <p class="font-bold text-gray-900">{{ $loan->customer->name ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Instansi</p>
                        <p class="font-semibold text-gray-700">{{ $loan->customer->instansi ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Domisili</p>
                        <p class="font-semibold text-gray-700">{{ $loan->customer->kota ?? '-' }}, {{ $loan->customer->provinsi ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Bank Penyalur</p>
                        <p class="font-semibold text-blue-700">{{ $loan->bank->name ?? 'Belum Dipilih' }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-blue-50 to-white/70 backdrop-blur-xl p-6 rounded-2xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-blue-100">
                <h3 class="text-md font-black text-blue-900 mb-1"><i class="fa-solid fa-pen-to-square mr-2"></i>Lengkapi Data</h3>
                <p class="text-xs text-blue-600 mb-4">Input NIK, Nominal, & Bank untuk lanjut ke tahap Pending.</p>
                
                <form wire:submit="updateFinancialData" class="space-y-4">
                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1">Nomor Induk Kependudukan</label>
                        <input type="text" wire:model="nik" class="w-full text-sm rounded-xl border-gray-200 bg-white focus:ring-blue-500/20 focus:border-blue-500" placeholder="Ketik 16 Digit NIK...">
                        @error('nik') <span class="text-red-500 text-[10px] mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1">Nominal Pinjaman (Rp)</label>
                        <input type="number" wire:model="amount" class="w-full text-sm rounded-xl border-gray-200 bg-white focus:ring-blue-500/20 focus:border-blue-500" placeholder="Minimal 1000000">
                        @error('amount') <span class="text-red-500 text-[10px] mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1">Bank Penyalur Mitra</label>
                        <select wire:model="bank_id" class="w-full text-sm rounded-xl border-gray-200 bg-white focus:ring-blue-500/20 focus:border-blue-500 cursor-pointer">
                            <option value="">-- Pilih Bank --</option>
                            @foreach($masterBanks as $bank)
                                <option value="{{ $bank->id }}">{{ $bank->code }} - {{ $bank->name }}</option>
                            @endforeach
                        </select>
                        @error('bank_id') <span class="text-red-500 text-[10px] mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    
                    @hasanyrole('Super User|Admin|Team Leader')
                    <button type="submit" wire:loading.attr="disabled" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 rounded-xl text-sm transition-colors shadow-md">
                        <span wire:loading.remove wire:target="updateFinancialData">Simpan Perubahan</span>
                        <span wire:loading wire:target="updateFinancialData"><i class="fa-solid fa-circle-notch fa-spin"></i> Menyimpan...</span>
                    </button>
                    @endhasanyrole
                </form>
            </div>

            @role('Super User|Team Leader')
                @if($loan->status !== 'completed')
                <div class="bg-indigo-600 p-6 rounded-2xl shadow-lg border border-indigo-500 relative overflow-hidden">
                    <div class="absolute top-0 right-0 -mr-4 -mt-4 text-indigo-500 opacity-30">
                        <i class="fa-solid fa-stamp text-6xl"></i>
                    </div>
                    <h3 class="text-sm font-black text-white mb-2 relative z-10">Otorisasi Pencairan</h3>
                    <p class="text-xs text-indigo-200 mb-4 relative z-10">Pastikan NIK, Nominal, dan Dokumen valid.</p>
                    <button wire:click="approveLoan" wire:confirm="Sahkan dokumen ini menjadi COMPLETED?" class="relative z-10 w-full bg-white hover:bg-gray-50 text-indigo-700 font-black py-2.5 rounded-xl shadow-md transition-transform active:scale-95">
                        Sahkan & Cairkan Dana
                    </button>
                </div>
                @endif
            @endrole
        </div>

        <div class="lg:col-span-2 space-y-6">
            
            @hasanyrole('Super User|Admin|Team Leader')
            <div class="bg-white/70 backdrop-blur-xl p-6 rounded-2xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-white">
                <h3 class="text-lg font-black text-gray-800 border-b border-gray-100 pb-3 mb-4">Unggah Berkas Pendukung</h3>
                
                @if (session()->has('success'))
                    <div class="mb-4 text-sm text-green-600 font-bold"><i class="fa-solid fa-check mr-1"></i> {{ session('success') }}</div>
                @endif

                <form wire:submit="uploadDocument" class="flex flex-col md:flex-row gap-4 items-end">
                    <div class="w-full md:w-1/3">
                        <label class="block text-xs font-bold text-gray-500 mb-2">Jenis Berkas</label>
                        <select wire:model="document_name" class="w-full text-sm border-gray-200 rounded-xl focus:ring-blue-500">
                            <option value="">-- Pilih --</option>
                            @foreach($documentOptions as $opt)
                                <option value="{{ $opt }}">{{ $opt }}</option>
                            @endforeach
                        </select>
                        @error('document_name') <span class="text-red-500 text-[10px] mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div class="w-full md:w-1/2">
                        <label class="block text-xs font-bold text-gray-500 mb-2">File (PDF/JPG, Max 5MB)</label>
                        <input type="file" wire:model="new_file" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 border border-gray-200 rounded-xl cursor-pointer">
                        @error('new_file') <span class="text-red-500 text-[10px] mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div class="w-full md:w-auto">
                        <button type="submit" wire:loading.attr="disabled" class="w-full bg-gray-800 hover:bg-gray-900 text-white font-bold py-2.5 px-6 rounded-xl text-sm transition-all shadow-md">
                            Unggah
                        </button>
                    </div>
                </form>
            </div>
            @endhasanyrole

            <div class="bg-white/70 backdrop-blur-xl p-6 rounded-2xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-white min-h-[300px]">
                <h3 class="text-lg font-black text-gray-800 border-b border-gray-100 pb-3 mb-4">Arsip Dokumen Tersimpan</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                    @forelse($documents as $doc)
                        <div class="bg-gray-50 border border-gray-100 rounded-xl p-4 flex flex-col items-center justify-center text-center hover:shadow-lg transition-all relative group">
                            
                            <div class="absolute top-2 right-2 text-green-500 bg-green-100 rounded-full w-6 h-6 flex items-center justify-center shadow-sm">
                                <i class="fa-solid fa-check text-[10px]"></i>
                            </div>

                            <div class="w-16 h-16 bg-white shadow-sm text-gray-400 rounded-2xl flex items-center justify-center mb-3 group-hover:scale-110 transition-transform">
                                @if(Str::endsWith($doc->file_path, '.pdf'))
                                    <i class="fa-solid fa-file-pdf text-3xl text-red-400"></i>
                                @else
                                    <i class="fa-solid fa-image text-3xl text-blue-400"></i>
                                @endif
                            </div>
                            
                            <p class="font-black text-sm text-gray-800">{{ $doc->document_name }}</p>
                            <p class="text-[10px] text-gray-400 mt-1 font-semibold">{{ $doc->created_at->format('d M Y, H:i') }}</p>
                            
                            <a href="{{ Storage::url($doc->file_path) }}" target="_blank" class="mt-4 w-full text-xs font-bold text-gray-700 bg-white border border-gray-200 py-2 rounded-lg hover:bg-blue-50 hover:text-blue-600 hover:border-blue-200 transition-colors">
                                Lihat Berkas
                            </a>
                        </div>
                    @empty
                        <div class="col-span-full flex flex-col items-center justify-center text-gray-400 py-10">
                            <i class="fa-solid fa-folder-open text-4xl mb-3 text-gray-300"></i>
                            <p class="text-sm font-semibold">Belum ada dokumen yang diunggah.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>