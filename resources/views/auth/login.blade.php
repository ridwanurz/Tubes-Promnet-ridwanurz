<x-guest-layout>
    <!-- Header Form -->
    <div class="mb-6 pb-4 border-b-2 border-black">
        <span class="inline-block bg-[#A3E635] text-black border-2 border-black px-2.5 py-0.5 font-mono-code text-[10px] font-extrabold uppercase tracking-wider mb-2">
            OTENTIKASI // PORTAL GRID
        </span>
        <h2 class="font-display text-2xl uppercase tracking-tight text-black">
            MASUK KE AKUN
        </h2>
        <p class="mt-1 font-mono-code text-xs text-zinc-600">
            Gunakan email dan kata sandi terdaftar untuk mengakses dashboard.
        </p>
    </div>

    <!-- Session Status -->
    @if (session('status'))
        <div class="mb-5 bg-[#A3E635] border-2 border-black px-4 py-3 font-mono-code text-xs font-bold text-black">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block font-mono-code text-xs font-extrabold uppercase tracking-wider text-black mb-2">
                ALAMAT EMAIL
            </label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="username"
                placeholder="nama@email.com"
                class="w-full bg-white border-2 border-black px-4 py-3 text-sm font-medium text-black focus:outline-none focus:bg-[#F7F796]/30 focus:shadow-[4px_4px_0px_#000] transition"
            />
            @if ($errors->get('email'))
                <ul class="mt-2 font-mono-code text-xs font-bold text-red-600 space-y-1">
                    @foreach ((array) $errors->get('email') as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            @endif
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block font-mono-code text-xs font-extrabold uppercase tracking-wider text-black mb-2">
                KATA SANDI
            </label>
            <input
                id="password"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="••••••••"
                class="w-full bg-white border-2 border-black px-4 py-3 text-sm font-medium text-black focus:outline-none focus:bg-[#F7F796]/30 focus:shadow-[4px_4px_0px_#000] transition"
            />
            @if ($errors->get('password'))
                <ul class="mt-2 font-mono-code text-xs font-bold text-red-600 space-y-1">
                    @foreach ((array) $errors->get('password') as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            @endif
        </div>

        <!-- Remember Me & Forgot Password -->
        <div class="flex flex-wrap items-center justify-between gap-2">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input
                    id="remember_me"
                    type="checkbox"
                    name="remember"
                    class="w-4 h-4 border-2 border-black text-[#7C3AED] focus:ring-0 focus:ring-offset-0"
                >
                <span class="ms-2 font-mono-code text-xs font-bold text-black">INGAT SAYA</span>
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}"
                   class="font-mono-code text-xs font-extrabold uppercase underline text-black hover:text-[#7C3AED]">
                    LUPA PASSWORD?
                </a>
            @endif
        </div>

        <!-- Submit Button -->
        <div class="pt-2">
            <button type="submit"
                    class="w-full brutal-btn bg-[#7C3AED] hover:bg-[#6D28D9] text-white py-3.5 px-6 font-mono-code text-xs font-extrabold uppercase tracking-wider cursor-pointer">
                MASUK SEKARANG →
            </button>
        </div>

        @if (Route::has('register'))
            <div class="pt-4 border-t-2 border-black text-center font-mono-code text-xs text-zinc-700">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-extrabold uppercase underline text-black hover:text-[#7C3AED] ml-1">
                    DAFTAR DI SINI
                </a>
            </div>
        @endif
    </form>
</x-guest-layout>