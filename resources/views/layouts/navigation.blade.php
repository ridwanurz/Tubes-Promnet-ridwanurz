<nav x-data="{ open: false }" class="bg-white border-b border-slate-200 sticky top-0 z-40">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo SIKMA -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-2.5">
                        <div class="w-8 h-8 rounded-lg bg-blue-700 text-white font-bold flex items-center justify-center text-base shadow-sm">
                            S
                        </div>
                        <span class="font-bold text-lg text-slate-900 tracking-tight">SIKMA</span>
                    </a>
                </div>

                <!-- Navigation Links Sesuai Role -->
                <div class="hidden space-x-6 sm:-my-px sm:ms-8 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('*.dashboard')">
                        Dashboard
                    </x-nav-link>

                    @if(auth()->user()->role === 'admin')
                        <x-nav-link :href="route('admin.activities.index')" :active="request()->routeIs('admin.activities.*')">
                            Verifikasi Kegiatan
                        </x-nav-link>
                        <x-nav-link :href="route('admin.tracer.index')" :active="request()->routeIs('admin.tracer.*')">
                            Rekap Tracer Study
                        </x-nav-link>
                    @elseif(auth()->user()->role === 'mahasiswa')
                        <x-nav-link :href="route('mahasiswa.activities.index')" :active="request()->routeIs('mahasiswa.activities.*')">
                            Kegiatan & Poin SKPI
                        </x-nav-link>
                    @elseif(auth()->user()->role === 'alumni')
                        <x-nav-link :href="route('alumni.tracer.edit')" :active="request()->routeIs('alumni.tracer.*')">
                            Formulir Tracer Study
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <!-- Settings Dropdown + Badge Role -->
            <div class="hidden sm:flex sm:items-center sm:ms-6 space-x-3">
                @php
                    $roleBadge = match(auth()->user()->role) {
                        'admin' => 'bg-red-100 text-red-700 border-red-200',
                        'mahasiswa' => 'bg-blue-100 text-blue-700 border-blue-200',
                        'alumni' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                        default => 'bg-slate-100 text-slate-700',
                    };
                @endphp
                <span class="px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wider rounded-full border {{ $roleBadge }}">
                    {{ auth()->user()->role }}
                </span>

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-slate-600 bg-white hover:text-slate-900 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            Profil Akun
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                Keluar (Log Out)
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger (Mobile) -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-slate-400 hover:text-slate-600 hover:bg-slate-100 focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden border-t border-slate-200">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('*.dashboard')">
                Dashboard
            </x-responsive-nav-link>

            @if(auth()->user()->role === 'admin')
                <x-responsive-nav-link :href="route('admin.activities.index')" :active="request()->routeIs('admin.activities.*')">
                    Verifikasi Kegiatan
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.tracer.index')" :active="request()->routeIs('admin.tracer.*')">
                    Rekap Tracer Study
                </x-responsive-nav-link>
            @elseif(auth()->user()->role === 'mahasiswa')
                <x-responsive-nav-link :href="route('mahasiswa.activities.index')" :active="request()->routeIs('mahasiswa.activities.*')">
                    Kegiatan & Poin SKPI
                </x-responsive-nav-link>
            @elseif(auth()->user()->role === 'alumni')
                <x-responsive-nav-link :href="route('alumni.tracer.edit')" :active="request()->routeIs('alumni.tracer.*')">
                    Formulir Tracer Study
                </x-responsive-nav-link>
            @endif
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-slate-200">
            <div class="px-4 flex items-center justify-between">
                <div>
                    <div class="font-medium text-base text-slate-800">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-slate-500">{{ Auth::user()->email }}</div>
                </div>
                <span class="px-2.5 py-0.5 text-[11px] font-bold uppercase rounded-full border {{ $roleBadge }}">
                    {{ auth()->user()->role }}
                </span>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    Profil Akun
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        Keluar (Log Out)
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>