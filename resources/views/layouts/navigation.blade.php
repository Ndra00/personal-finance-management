<nav x-data="{ open: false, openNotif: false }" class="bg-slate-900 border-b border-slate-800 sticky top-0 z-50 shadow-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                
                {{-- ================= LOGO KELOLABIDJAK ================= --}}
                <div class="shrink-0 flex items-center mr-8">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2 hover:opacity-90 transition-opacity">
                        <div class="w-8 h-8 bg-blue-500 rounded-lg flex items-center justify-center text-white shadow-md">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                        </div>
                        <span class="text-xl font-extrabold tracking-tight text-white">
                            Kelola<span class="text-blue-400">Bidjak</span>
                        </span>
                    </a>
                </div>

                {{-- ================= MENU DESKTOP ================= --}}
                <div class="hidden sm:flex space-x-1">
                    <a href="{{ route('dashboard') }}" class="px-4 py-2 rounded-xl text-sm transition-all {{ request()->routeIs('dashboard') ? 'bg-slate-800 text-white font-bold shadow-inner' : 'text-slate-300 hover:bg-slate-800 hover:text-white font-medium' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('transactions.index') }}" class="px-4 py-2 rounded-xl text-sm transition-all {{ request()->routeIs('transactions.*') ? 'bg-slate-800 text-white font-bold shadow-inner' : 'text-slate-300 hover:bg-slate-800 hover:text-white font-medium' }}">
                        Transaksi
                    </a>
                    <a href="{{ route('budgets.index') }}" class="px-4 py-2 rounded-xl text-sm transition-all {{ request()->routeIs('budgets.*') ? 'bg-slate-800 text-white font-bold shadow-inner' : 'text-slate-300 hover:bg-slate-800 hover:text-white font-medium' }}">
                        Anggaran
                    </a>
                    <a href="{{ route('accounts.index') }}" class="px-4 py-2 rounded-xl text-sm transition-all {{ request()->routeIs('accounts.*') ? 'bg-slate-800 text-white font-bold shadow-inner' : 'text-slate-300 hover:bg-slate-800 hover:text-white font-medium' }}">
                        Dompet & Akun
                    </a>
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6 space-x-2">
                
                {{-- ================= SECTION NOTIFIKASI ================= --}}
                <div class="relative">
                    <button @click="openNotif = !openNotif" @click.outside="openNotif = false"
                        class="relative p-2 rounded-full text-slate-400 hover:bg-slate-800 hover:text-white focus:outline-none transition-colors">
                        
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V4a2 2 0 10-4 0v1.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0a3 3 0 11-6 0h6z" />
                        </svg>

                        @php $unreadCount = auth()->user()->unreadNotifications->count(); @endphp
                        @if($unreadCount > 0)
                            <span class="absolute top-1 right-1 flex h-4 w-4 items-center justify-center text-[10px] font-bold text-white bg-red-500 rounded-full border-2 border-slate-900">
                                {{ $unreadCount }}
                            </span>
                        @endif
                    </button>

                    <div x-show="openNotif" style="display: none;"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 scale-95 translate-y-[-10px]"
                         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                         x-transition:leave-end="opacity-0 scale-95 translate-y-[-10px]"
                         class="absolute right-0 mt-3 w-80 bg-white border border-gray-100 rounded-2xl shadow-xl shadow-gray-200/50 z-50 overflow-hidden">

                        <div class="px-5 py-3 font-bold text-gray-800 border-b border-gray-50 bg-gray-50 flex justify-between items-center">
                            <span>Notifikasi</span>
                            @if($unreadCount > 0)
                                <span class="text-xs text-blue-600 bg-blue-50 px-2 py-1 rounded-md">{{ $unreadCount }} Baru</span>
                            @endif
                        </div>

                        <div class="max-h-80 overflow-y-auto">
                            @forelse(auth()->user()->unreadNotifications as $notif)
                                <div class="px-5 py-4 hover:bg-gray-50 border-b border-gray-50 last:border-0 transition-colors group">
                                    <div class="flex justify-between items-start">
                                        <p class="text-sm font-bold text-gray-800">
                                            {{ $notif->data['title'] ?? 'Peringatan Anggaran' }}
                                        </p>
                                        
                                        <form action="{{ route('notifications.read', $notif->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="text-gray-300 hover:text-blue-600 transition p-1 bg-white rounded-md shadow-sm opacity-0 group-hover:opacity-100 border border-gray-100" title="Tandai sudah dibaca">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                    <p class="text-xs text-gray-500 mt-1.5 leading-relaxed">
                                        {{ $notif->data['message'] }}
                                    </p>
                                    <p class="text-[10px] font-medium text-gray-400 mt-2 flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        {{ $notif->created_at->diffForHumans() }}
                                    </p>
                                </div>
                            @empty
                                <div class="px-4 py-10 text-sm text-gray-400 text-center flex flex-col items-center">
                                    <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center mb-3">
                                        <svg class="w-6 h-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V4a2 2 0 10-4 0v1.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0a3 3 0 11-6 0h6z"></path></svg>
                                    </div>
                                    Belum ada notifikasi baru
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                {{-- ================= PROFIL DROPDOWN ================= --}}
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-4 py-2 border border-transparent text-sm leading-4 font-bold rounded-xl text-slate-200 hover:bg-slate-800 hover:text-white focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')" class="font-medium text-gray-700 hover:bg-gray-50">
                            Profil Saya
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();" class="font-medium text-red-600 hover:bg-red-50 hover:text-red-700">
                                Keluar Akun
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            {{-- Hamburger Mobile --}}
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- ================= MENU MOBILE ================= --}}
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-slate-900 border-t border-slate-800">
        <div class="pt-2 pb-3 space-y-1 px-2">
            <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded-lg text-base font-medium {{ request()->routeIs('dashboard') ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">Dashboard</a>
            <a href="{{ route('transactions.index') }}" class="block px-3 py-2 rounded-lg text-base font-medium {{ request()->routeIs('transactions.*') ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">Transaksi</a>
            <a href="{{ route('budgets.index') }}" class="block px-3 py-2 rounded-lg text-base font-medium {{ request()->routeIs('budgets.*') ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">Anggaran</a>
            <a href="{{ route('accounts.index') }}" class="block px-3 py-2 rounded-lg text-base font-medium {{ request()->routeIs('accounts.*') ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">Dompet & Akun</a>
        </div>

        <div class="pt-4 pb-4 border-t border-slate-800">
            <div class="px-5">
                <div class="font-bold text-base text-white">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-slate-400">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1 px-2">
                <a href="{{ route('profile.edit') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-slate-300 hover:text-white hover:bg-slate-800">Profil Saya</a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();" class="block px-3 py-2 rounded-lg text-base font-medium text-red-400 hover:text-red-300 hover:bg-slate-800">
                        Keluar Akun
                    </a>
                </form>
            </div>
        </div>
    </div>
</nav>