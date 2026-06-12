<div class="max-w-4xl mx-auto bg-white/70 backdrop-blur-xl p-8 rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-white mt-6">
    
    <div class="mb-8 border-b border-gray-100 pb-5">
        <h2 class="text-2xl font-black bg-clip-text text-transparent bg-gradient-to-r from-blue-800 to-indigo-600">Input Data Awal Nasabah</h2>
        <p class="text-sm text-gray-500 mt-1">Lengkapi profil dasar prospek. Data domisili kini terintegrasi dengan Database Master.</p>
    </div>

    <form wire:submit="save" class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            <div>
                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Nama Lengkap</label>
                <input type="text" wire:model="customer_name" class="w-full rounded-xl border-gray-200 bg-white/50 focus:ring-blue-500/20 text-sm shadow-sm" placeholder="Sesuai KTP">
                @error('customer_name') <span class="text-red-500 text-[10px] mt-1 block font-bold">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Instansi / Perusahaan</label>
                <input type="text" wire:model="instansi" class="w-full rounded-xl border-gray-200 bg-white/50 focus:ring-blue-500/20 text-sm shadow-sm" placeholder="Cth: PT. Angin Ribut">
                @error('instansi') <span class="text-red-500 text-[10px] mt-1 block font-bold">{{ $message }}</span> @enderror
            </div>

            <div class="md:col-span-2 bg-gray-50/50 p-6 rounded-2xl border border-gray-100 grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2 mb-2">
                    <h3 class="text-xs font-black text-gray-700 uppercase tracking-widest"><i class="fa-solid fa-map-location-dot text-blue-500 mr-2"></i>Alamat Domisili</h3>
                </div>

                <div>
                    <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Provinsi</label>
                    <select wire:model.live="province_id" class="w-full rounded-xl border-gray-200 bg-white/50 focus:ring-blue-500/20 text-sm shadow-sm cursor-pointer">
                        <option value="">-- Pilih Provinsi --</option>
                        @foreach($daftarProvinsi as $prov)
                            <option value="{{ $prov->id }}">{{ $prov->name }}</option>
                        @endforeach
                    </select>
                    @error('province_id') <span class="text-red-500 text-[10px] mt-1 block font-bold">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Kota / Kabupaten</label>
                    <select wire:model="city_id" class="w-full rounded-xl border-gray-200 bg-white/50 focus:ring-blue-500/20 text-sm shadow-sm cursor-pointer disabled:opacity-50" {{ empty($daftarKota) ? 'disabled' : '' }}>
                        <option value="">-- Pilih Kota --</option>
                        @foreach($daftarKota as $cty)
                            <option value="{{ $cty->id }}">{{ $cty->name }}</option>
                        @endforeach
                    </select>
                    <div wire:loading wire:target="province_id" class="text-[10px] text-blue-500 font-bold mt-1"><i class="fa-solid fa-circle-notch fa-spin mr-1"></i>Memuat kota...</div>
                    @error('city_id') <span class="text-red-500 text-[10px] mt-1 block font-bold">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Kecamatan</label>
                    <input type="text" wire:model="kecamatan" class="w-full rounded-xl border-gray-200 bg-white/50 focus:ring-blue-500/20 text-sm shadow-sm" placeholder="Ketik nama kecamatan...">
                    @error('kecamatan') <span class="text-red-500 text-[10px] mt-1 block font-bold">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Kelurahan / Desa</label>
                    <input type="text" wire:model="kelurahan" class="w-full rounded-xl border-gray-200 bg-white/50 focus:ring-blue-500/20 text-sm shadow-sm" placeholder="Ketik nama kelurahan...">
                    @error('kelurahan') <span class="text-red-500 text-[10px] mt-1 block font-bold">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>

        <div class="bg-blue-50/50 p-6 rounded-2xl border-2 border-dashed border-blue-200 hover:border-blue-400 transition-colors">
            <label class="block text-xs font-black text-blue-800 uppercase tracking-widest mb-3"><i class="fa-solid fa-id-card mr-2"></i>Unggah Foto KTP (Maks 2MB)</label>
            <input type="file" wire:model="ktp_file" accept="image/*" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-6 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-blue-600 file:text-white hover:file:bg-blue-700 transition-colors cursor-pointer">
            @error('ktp_file') <span class="text-red-500 text-[10px] mt-2 block font-bold">{{ $message }}</span> @enderror
            
            @if ($ktp_file)
                <div class="mt-4 flex items-center gap-4 bg-white p-2 pr-4 rounded-xl border border-gray-100 shadow-sm w-max">
                    <img src="{{ $ktp_file->temporaryUrl() }}" class="h-12 w-16 object-cover rounded border border-gray-200">
                    <span class="text-[10px] font-black text-green-600 uppercase tracking-wider"><i class="fa-solid fa-check-circle mr-1"></i> Siap Diunggah</span>
                </div>
            @endif
        </div>

        <div class="flex justify-end pt-4 border-t border-gray-100 mt-6">
            <button type="submit" wire:loading.attr="disabled" class="bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold py-3 px-8 rounded-xl shadow-[0_4px_14px_0_rgba(79,70,229,0.39)] transition-all flex items-center gap-2">
                <span wire:loading.remove wire:target="save"><i class="fa-solid fa-paper-plane mr-2"></i> Daftarkan Prospek</span>
                <span wire:loading wire:target="save"><i class="fa-solid fa-circle-notch fa-spin mr-2"></i> Sedang Menyimpan...</span>
            </button>
        </div>
    </form>
</div>