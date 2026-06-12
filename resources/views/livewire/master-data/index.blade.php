<div class="max-w-7xl mx-auto space-y-6">
    <div class="bg-white/70 backdrop-blur-xl p-6 rounded-3xl border border-white shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
        <h2 class="text-2xl font-black bg-clip-text text-transparent bg-gradient-to-r from-gray-800 to-gray-600"><i class="fa-solid fa-database mr-2 text-blue-600"></i> Pusat Data Master</h2>
        <p class="text-sm text-gray-500 mt-1">Kelola data referensi inti untuk operasional sistem PT. MHD.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        
        <a href="#" class="group block bg-gradient-to-br from-white/80 to-white/40 backdrop-blur-xl p-6 rounded-3xl border border-white shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 relative overflow-hidden">
            <div class="absolute -right-6 -top-6 text-blue-500/10 transition-transform group-hover:scale-110 group-hover:rotate-12">
                <i class="fa-solid fa-building-columns text-9xl"></i>
            </div>
            <div class="relative z-10">
                <div class="w-14 h-14 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center text-2xl mb-4 shadow-inner">
                    <i class="fa-solid fa-building-columns"></i>
                </div>
                <h3 class="text-lg font-black text-gray-800 mb-1">Master Bank Mitra</h3>
                <p class="text-xs text-gray-500 font-medium mb-4">Kelola daftar bank penyalur.</p>
                <div class="flex items-center justify-between border-t border-gray-100/50 pt-4">
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Total Data</span>
                    <span class="text-sm font-black text-blue-600 bg-blue-50 px-3 py-1 rounded-lg">{{ $totalBank }} Bank</span>
                </div>
            </div>
        </a>

        <a href="#" class="group block bg-gradient-to-br from-white/80 to-white/40 backdrop-blur-xl p-6 rounded-3xl border border-white shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 relative overflow-hidden">
            <div class="absolute -right-6 -top-6 text-emerald-500/10 transition-transform group-hover:scale-110 group-hover:rotate-12">
                <i class="fa-solid fa-map-location-dot text-9xl"></i>
            </div>
            <div class="relative z-10">
                <div class="w-14 h-14 bg-emerald-100 text-emerald-600 rounded-2xl flex items-center justify-center text-2xl mb-4 shadow-inner">
                    <i class="fa-solid fa-map-location-dot"></i>
                </div>
                <h3 class="text-lg font-black text-gray-800 mb-1">Master Wilayah</h3>
                <p class="text-xs text-gray-500 font-medium mb-4">Kelola data Provinsi & Kota.</p>
                <div class="flex items-center justify-between border-t border-gray-100/50 pt-4">
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Total Data</span>
                    <span class="text-sm font-black text-emerald-600 bg-emerald-50 px-3 py-1 rounded-lg">{{ $totalProvinsi }} Prov / {{ $totalKota }} Kota</span>
                </div>
            </div>
        </a>

        <a href="#" class="group block bg-gradient-to-br from-white/80 to-white/40 backdrop-blur-xl p-6 rounded-3xl border border-white shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 relative overflow-hidden">
            <div class="absolute -right-6 -top-6 text-purple-500/10 transition-transform group-hover:scale-110 group-hover:rotate-12">
                <i class="fa-solid fa-users-gear text-9xl"></i>
            </div>
            <div class="relative z-10">
                <div class="w-14 h-14 bg-purple-100 text-purple-600 rounded-2xl flex items-center justify-center text-2xl mb-4 shadow-inner">
                    <i class="fa-solid fa-users-gear"></i>
                </div>
                <h3 class="text-lg font-black text-gray-800 mb-1">Manajemen Pengguna</h3>
                <p class="text-xs text-gray-500 font-medium mb-4">Kelola akun staf & hak akses role.</p>
                <div class="flex items-center justify-between border-t border-gray-100/50 pt-4">
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Total Data</span>
                    <span class="text-sm font-black text-purple-600 bg-purple-50 px-3 py-1 rounded-lg">{{ $totalUser }} Akun</span>
                </div>
            </div>
        </a>

    </div>
</div>