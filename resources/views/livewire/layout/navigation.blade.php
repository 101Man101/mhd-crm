    <nav x-data="{ open: false }" class="bg-white/80 backdrop-blur-xl border-b border-white shadow-[0_4px_30px_rgba(0,0,0,0.05)] sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex">
                    <div class="shrink-0 flex items-center">
                        <a href="{{ route('dashboard') }}" wire:navigate class="transform transition duration-300 hover:scale-105">
                            <div class="w-10 h-10 bg-gradient-to-br from-blue-600 to-indigo-700 text-white rounded-xl flex items-center justify-center font-black text-xl shadow-md border border-white/20">
                                M
                            </div>
                        </a>
                    </div>

                    <div class="hidden space-x-6 sm:-my-px sm:ms-10 sm:flex items-center">
                        
                        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" wire:navigate class="font-bold text-gray-600 hover:text-blue-600 transition-colors">
                            <i class="fa-solid fa-chart-pie mr-2 {{ request()->routeIs('dashboard') ? 'text-blue-600' : 'text-gray-400' }}"></i> {{ __('Dashboard') }}
                        </x-nav-link>

                        <x-nav-link :href="route('pengajuan.daftar')" :active="request()->routeIs('pengajuan.*')" wire:navigate class="font-bold text-gray-600 hover:text-blue-600 transition-colors">
                            <i class="fa-solid fa-folder-open mr-2 {{ request()->routeIs('pengajuan.*') ? 'text-blue-600' : 'text-gray-400' }}"></i> {{ __('Data Pengajuan') }}
                        </x-nav-link>

                        @hasanyrole('Super User|Admin')
                        <x-nav-link :href="route('master-data.index')" :active="request()->routeIs('master-data.*')" wire:navigate class="font-bold text-gray-600 hover:text-blue-600 transition-colors">
                            <i class="fa-solid fa-database mr-2 {{ request()->routeIs('master-data.*') ? 'text-blue-600' : 'text-gray-400' }}"></i> {{ __('Data Master') }}
                        </x-nav-link>
                        @endhasanyrole

                    </div>
                </div>

                <div class="hidden sm:flex sm:items-center sm:ms-6">
                    <x-dropdown align="right" width="56">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-4 py-2 border border-white/50 text-sm leading-4 font-bold rounded-xl text-gray-600 bg-white/50 hover:bg-white hover:shadow-sm focus:outline-none transition ease-in-out duration-150 shadow-sm backdrop-blur-md">
                                
                                <div class="w-7 h-7 rounded-full bg-gradient-to-tr from-blue-100 to-indigo-50 text-blue-600 flex items-center justify-center mr-2 text-xs border border-blue-200">
                                    <i class="fa-solid fa-user-astronaut"></i>
                                </div>
                                
                                <div x-data="{{ json_encode(['name' => auth()->user()->name]) }}" x-text="name" x-on:profile-updated.window="name = $event.detail.name"></div>

                                <div class="ms-2">
                                    <svg class="fill-current h-4 w-4 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <div class="px-4 py-3 border-b border-gray-50 bg-gray-50/50">
                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Akses Sistem</p>
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold bg-blue-100 text-blue-800">
                                    <i class="fa-solid fa-shield-halved mr-1"></i> {{ auth()->user()->roles->pluck('name')->implode(', ') }}
                                </span>
                            </div>

                            <x-dropdown-link :href="route('profile')" wire:navigate class="text-gray-600 font-semibold hover:text-blue-600 mt-1">
                                <i class="fa-solid fa-id-badge w-5 text-gray-400"></i> {{ __('Pengaturan Profil') }}
                            </x-dropdown-link>

                            <button wire:click="logout" class="w-full text-start">
                                <x-dropdown-link class="text-red-600 font-bold hover:bg-red-50">
                                    <i class="fa-solid fa-right-from-bracket w-5 text-red-400"></i> {{ __('Keluar Aplikasi') }}
                                </x-dropdown-link>
                            </button>
                        </x-slot>
                    </x-dropdown>
                </div>

                <div class="-me-2 flex items-center sm:hidden">
                    <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-xl text-gray-400 hover:text-gray-500 hover:bg-gray-50 focus:outline-none focus:bg-gray-50 focus:text-gray-500 transition duration-150 ease-in-out border border-transparent hover:border-gray-100">
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-white/90 backdrop-blur-xl border-t border-gray-100 absolute w-full shadow-lg">
            <div class="pt-2 pb-3 space-y-1">
                <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" wire:navigate class="font-bold">
                    <i class="fa-solid fa-chart-pie mr-2 {{ request()->routeIs('dashboard') ? 'text-blue-600' : 'text-gray-400' }}"></i> {{ __('Dashboard') }}
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('pengajuan.daftar')" :active="request()->routeIs('pengajuan.*')" wire:navigate class="font-bold">
                    <i class="fa-solid fa-folder-open mr-2 {{ request()->routeIs('pengajuan.*') ? 'text-blue-600' : 'text-gray-400' }}"></i> {{ __('Data Pengajuan') }}
                </x-responsive-nav-link>

                @hasanyrole('Super User|Admin')
                <x-responsive-nav-link :href="route('master-data.index')" :active="request()->routeIs('master-data.*')" wire:navigate class="font-bold">
                    <i class="fa-solid fa-database mr-2 {{ request()->routeIs('master-data.*') ? 'text-blue-600' : 'text-gray-400' }}"></i> {{ __('Data Master') }}
                </x-responsive-nav-link>
                @endhasanyrole
            </div>

            <div class="pt-4 pb-1 border-t border-gray-100 bg-gray-50/50">
                <div class="px-4 flex items-center">
                    <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mr-3 border border-blue-200">
                        <i class="fa-solid fa-user-astronaut"></i>
                    </div>
                    <div>
                        <div class="font-black text-base text-gray-800" x-data="{{ json_encode(['name' => auth()->user()->name]) }}" x-text="name" x-on:profile-updated.window="name = $event.detail.name"></div>
                        <div class="font-semibold text-xs text-gray-500">{{ auth()->user()->roles->pluck('name')->implode(', ') }}</div>
                    </div>
                </div>

                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('profile')" wire:navigate class="font-semibold text-gray-600">
                        <i class="fa-solid fa-id-badge mr-2 text-gray-400"></i> {{ __('Pengaturan Profil') }}
                    </x-responsive-nav-link>

                    <button wire:click="logout" class="w-full text-start">
                        <x-responsive-nav-link class="text-red-600 font-bold hover:bg-red-50">
                            <i class="fa-solid fa-right-from-bracket mr-2 text-red-400"></i> {{ __('Keluar Aplikasi') }}
                        </x-responsive-nav-link>
                    </button>
                </div>
            </div>
        </div>
    </nav>