<nav x-data="{ open: false }" class="bg-white border-b-2 border-black sticky top-0 z-40">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto flex items-stretch justify-between h-16">
        <div class="flex items-stretch">
            <!-- Brand Block GRID -->
            <a href="{{ route('dashboard') }}"
               class="bg-[#A3E635] hover:bg-[#93d626] border-r-2 border-black px-6 flex items-center font-display text-xl tracking-tight text-black transition">
                GRID
            </a>

            <!-- Navigation Links Sesuai Role -->
            <div class="hidden sm:flex items-center space-x-2 px-6 font-mono-code text-xs font-extrabold uppercase tracking-wider">
                <a href="{{ route('dashboard') }}"
                   class="px-3.5 py-2 border-2 transition {{ request()->routeIs('*.dashboard') || request()->routeIs('dashboard') ? 'bg-[#7C3AED] text-white border-black shadow-[3px_3px_0px_#000]' : 'bg-white text-black border-transparent hover:border-black' }}">
                    DASHBOARD
                </a>

                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.activities.index') }}"
                       class="px-3.5 py-2 border-2 transition {{ request()->routeIs('admin.activities.*') ? 'bg-[#7C3AED] text-white border-black shadow-[3px_3px_0px_#000]' : 'bg-white text-black border-transparent hover:border-black' }}">
                        VERIFIKASI KEGIATAN
                    </a>
                    <a href="{{ route('admin.tracer.index') }}"
                       class="px-3.5 py-2 border-2 transition {{ request()->routeIs('admin.tracer.*') ? 'bg-[#7C3AED] text-white border-black shadow-[3px_3px_0px_#000]' : 'bg-white text-black border-transparent hover:border-black' }}">
                        REKAP TRACER STUDY
                    </a>
                @elseif(auth()->user()->role === 'mahasiswa')
                    <a href="{{ route('mahasiswa.activities.index') }}"
                       class="px-3.5 py-2 border-2 transition {{ request()->routeIs('mahasiswa.activities.*') ? 'bg-[#7C3AED] text-white border-black shadow-[3px_3px_0px_#000]' : 'bg-white text-black border-transparent hover:border-black' }}">
                        KEGIATAN & POIN SKPI
                    </a>
                @elseif(auth()->user()->role === 'alumni')
                    <a href="{{ route('alumni.tracer.edit') }}"
                       class="px-3.5 py-2 border-2 transition {{ request()->routeIs('alumni.tracer.*') ? 'bg-[#7C3AED] text-white border-black shadow-[3px_3px_0px_#000]' : 'bg-white text-black border-transparent hover:border-black' }}">
                        FORMULIR TRACER STUDY
                    </a>
                @endif
            </div>
        </div>

        <!-- Settings Dropdown + Badge Role -->
        <div class="hidden sm:flex items-center px-6 space-x-3">
            @php
                $roleBadge = match(auth()->user()->role) {
                    'admin' => 'bg-[#FF7A9E] text-black',
                    'mahasiswa' => 'bg-[#F7F796] text-black',
                    'alumni' => 'bg-[#A3E635] text-black',
                    default => 'bg-zinc-200 text-black',
                };
            @endphp

            <span class="px-3 py-1 border-2 border-black font-mono-code text-[11px] font-extrabold uppercase tracking-wider {{ $roleBadge }}">
                {{ auth()->user()->role }}
            </span>

            <x-dropdown align="right" width="48">
                <x-slot name="trigger">
                    <button class="brutal-btn bg-white text-black px-3.5 py-2 font-mono-code text-xs font-extrabold uppercase tracking-wider inline-flex items-center gap-2 cursor-pointer">
                        <span>{{ Auth::user()->name }}</span>
                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </x-slot>

                <x-slot name="content">
                    <div class="border-2 border-black bg-white shadow-[4px_4px_0px_#000]">
                        <a href="{{ route('profile.edit') }}"
                           class="block px-4 py-2.5 font-mono-code text-xs font-bold uppercase text-black hover:bg-[#F7F796] border-b-2 border-black transition">
                            PROFIL AKUN
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="w-full text-left px-4 py-2.5 font-mono-code text-xs font-bold uppercase text-black hover:bg-[#FF7A9E] transition cursor-pointer">
                                KELUAR (LOG OUT)
                            </button>
                        </form>
                    </div>
                </x-slot>
            </x-dropdown>
        </div>

        <!-- Hamburger (Mobile) -->
        <div class="flex items-center px-4 sm:hidden">
            <button @click="open = ! open"
                    class="brutal-btn bg-[#F7F796] p-2 text-black focus:outline-none">
                <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                    <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="square" stroke-linejoin="miter" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16" />
                    <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="square" stroke-linejoin="miter" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden border-t-2 border-black bg-white">
        <div class="p-4 space-y-2 font-mono-code text-xs font-extrabold uppercase">
            <a href="{{ route('dashboard') }}"
               class="block px-3 py-2.5 border-2 border-black {{ request()->routeIs('*.dashboard') || request()->routeIs('dashboard') ? 'bg-[#7C3AED] text-white' : 'bg-white text-black' }}">
                DASHBOARD
            </a>

            @if(auth()->user()->role === 'admin')
                <a href="{{ route('admin.activities.index') }}"
                   class="block px-3 py-2.5 border-2 border-black {{ request()->routeIs('admin.activities.*') ? 'bg-[#7C3AED] text-white' : 'bg-white text-black' }}">
                    VERIFIKASI KEGIATAN
                </a>
                <a href="{{ route('admin.tracer.index') }}"
                   class="block px-3 py-2.5 border-2 border-black {{ request()->routeIs('admin.tracer.*') ? 'bg-[#7C3AED] text-white' : 'bg-white text-black' }}">
                    REKAP TRACER STUDY
                </a>
            @elseif(auth()->user()->role === 'mahasiswa')
                <a href="{{ route('mahasiswa.activities.index') }}"
                   class="block px-3 py-2.5 border-2 border-black {{ request()->routeIs('mahasiswa.activities.*') ? 'bg-[#7C3AED] text-white' : 'bg-white text-black' }}">
                    KEGIATAN & POIN SKPI
                </a>
            @elseif(auth()->user()->role === 'alumni')
                <a href="{{ route('alumni.tracer.edit') }}"
                   class="block px-3 py-2.5 border-2 border-black {{ request()->routeIs('alumni.tracer.*') ? 'bg-[#7C3AED] text-white' : 'bg-white text-black' }}">
                    FORMULIR TRACER STUDY
                </a>
            @endif
        </div>

        <!-- Responsive Settings Options -->
        <div class="p-4 border-t-2 border-black bg-zinc-100">
            <div class="flex items-center justify-between mb-3">
                <div>
                    <div class="font-display text-sm uppercase text-black">{{ Auth::user()->name }}</div>
                    <div class="font-mono-code text-xs text-zinc-600">{{ Auth::user()->email }}</div>
                </div>
                <span class="px-2.5 py-1 border-2 border-black font-mono-code text-[11px] font-extrabold uppercase {{ $roleBadge }}">
                    {{ auth()->user()->role }}
                </span>
            </div>

            <div class="space-y-2 font-mono-code text-xs font-extrabold uppercase">
                <a href="{{ route('profile.edit') }}"
                   class="block px-3 py-2 border-2 border-black bg-white text-black">
                    PROFIL AKUN
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full text-left px-3 py-2 border-2 border-black bg-[#FF7A9E] text-black uppercase font-extrabold">
                        KELUAR (LOG OUT)
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>