<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'MHD CRM') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    class="font-sans antialiased text-gray-900 bg-gradient-to-br from-slate-50 via-blue-50/50 to-indigo-50 min-h-screen flex"
    x-data="{ sidebarOpen: false }">

    <div x-show="sidebarOpen" x-transition.opacity class="fixed inset-0 z-40 bg-gray-900/40 backdrop-blur-sm lg:hidden"
        @click="sidebarOpen = false"></div>

    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        class="fixed inset-y-0 left-0 z-50 w-64 transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:inset-auto flex flex-col bg-white/60 backdrop-blur-xl border-r border-white/80 shadow-[4px_0_24px_rgba(0,0,0,0.03)]">

        <div class="flex items-center justify-center h-24 border-b border-white/50 px-6">
            <div class="text-center">
                <h2
                    class="text-3xl font-black bg-clip-text text-transparent bg-gradient-to-r from-blue-600 to-indigo-600 tracking-tighter">
                    MHD.
                </h2>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-1">CRM Analytics</p>
            </div>
        </div>

        <nav class="flex-1 px-4 py-8 space-y-2.5 overflow-y-auto">

            <a href="{{ route('dashboard') }}" wire:navigate
                class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-300 {{ request()->routeIs('dashboard') ? 'bg-blue-600/10 text-blue-700 shadow-sm border border-blue-100/50' : 'text-gray-500 hover:bg-white/60 hover:text-gray-900' }}">
                <i class="fa-solid fa-chart-pie w-5 text-center"></i>
                <span class="font-bold text-sm">Dashboard</span>
            </a>
            <a href="{{ route('nasabah.index') }}" wire:navigate
                class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-300 {{ request()->routeIs('nasabah.*') ? 'bg-blue-600/10 text-blue-700 shadow-sm border border-blue-100/50' : 'text-gray-500 hover:bg-white/60 hover:text-gray-900' }}">
                <i class="fa-solid fa-users w-5 text-center"></i>
                <span class="font-bold text-sm">Data Nasabah</span>
            </a>
            <a href="{{ route('pengajuan.daftar') }}" wire:navigate
                class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-300 {{ request()->routeIs('pengajuan.daftar', 'pengajuan.detail') ? 'bg-blue-600/10 text-blue-700 shadow-sm border border-blue-100/50' : 'text-gray-500 hover:bg-white/60 hover:text-gray-900' }}">
                <i class="fa-solid fa-folder-open w-5 text-center"></i>
                <span class="font-bold text-sm">Data Pengajuan</span>
            </a>

            <a href="{{ route('pengajuan.baru') }}" wire:navigate
                class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-300 {{ request()->routeIs('pengajuan.baru') ? 'bg-blue-600/10 text-blue-700 shadow-sm border border-blue-100/50' : 'text-gray-500 hover:bg-white/60 hover:text-gray-900' }}">
                <i class="fa-solid fa-file-circle-plus w-5 text-center"></i>
                <span class="font-bold text-sm">Input Nasabah</span>
            </a>

            @hasanyrole('Super User|Admin')
                <div class="pt-4 pb-1">
                    <p class="px-4 text-[10px] font-black tracking-widest text-gray-400 uppercase">Pengaturan</p>
                </div>
                <a href="{{ route('master-data.index') }}" wire:navigate
                    class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-300 {{ request()->routeIs('master-data.*') ? 'bg-blue-600/10 text-blue-700 shadow-sm border border-blue-100/50' : 'text-gray-500 hover:bg-white/60 hover:text-gray-900' }}">
                    <i class="fa-solid fa-database w-5 text-center"></i>
                    <span class="font-bold text-sm">Data Master</span>
                </a>
            @endhasanyrole

        </nav>

        <div class="p-5 border-t border-white/50">
            <div
                class="p-3 rounded-2xl bg-white/40 border border-white/60 shadow-sm flex items-center justify-between backdrop-blur-md hover:bg-white/60 transition-colors">
                <a href="{{ route('profile') }}" wire:navigate
                    class="flex items-center gap-3 overflow-hidden cursor-pointer">
                    <div
                        class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-white font-bold text-xs flex-shrink-0">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div class="flex flex-col min-w-0">
                        <span class="text-xs font-extrabold text-gray-800 truncate">{{ Auth::user()->name }}</span>
                        <span
                            class="text-[9px] font-bold text-blue-600 uppercase tracking-wider">{{ Auth::user()->roles->pluck('name')->first() ?? 'User' }}</span>
                    </div>
                </a>

                <form method="POST" action="{{ route('logout') }}" class="flex-shrink-0">
                    @csrf
                    <button type="submit"
                        class="text-gray-400 hover:text-red-500 transition-colors p-2 rounded-lg hover:bg-red-50"
                        title="Keluar">
                        <i class="fa-solid fa-power-off text-sm"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <div class="flex-1 flex flex-col min-w-0 h-screen overflow-hidden">

        <header
            class="lg:hidden flex items-center justify-between bg-white/60 backdrop-blur-xl border-b border-white/50 px-6 py-4 relative z-30">
            <h2 class="text-xl font-black bg-clip-text text-transparent bg-gradient-to-r from-blue-600 to-indigo-600">
                MHD.</h2>
            <button @click="sidebarOpen = true"
                class="text-gray-500 hover:text-gray-900 focus:outline-none p-2 rounded-lg bg-white/50 border border-gray-100">
                <i class="fa-solid fa-bars text-lg"></i>
            </button>
        </header>

        <main class="flex-1 overflow-y-auto p-4 md:p-8 relative z-10 scroll-smooth">
            {{ $slot }}
        </main>
    </div>

</body>

</html>
