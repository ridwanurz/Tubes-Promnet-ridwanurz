<x-guest-layout>
    <!-- Header Form -->
    <div class="mb-6 pb-4 border-b-2 border-black">
        <span class="inline-block bg-[#F7F796] text-black border-2 border-black px-2.5 py-0.5 font-mono-code text-[10px] font-extrabold uppercase tracking-wider mb-2">
            KEAMANAN // AREA TERPROTEKSI
        </span>
        <h2 class="font-display text-2xl uppercase tracking-tight text-black">
            KONFIRMASI KATA SANDI
        </h2>
        <p class="mt-2 font-mono-code text-xs text-zinc-700 leading-relaxed">
            Ini adalah area aman aplikasi. Silakan konfirmasi kata sandi Anda terlebih dahulu sebelum melanjutkan.
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
        @csrf

        <!-- Password -->
        <div>
            <label for="password" class="block font-mono-code text-xs font-extrabold uppercase tracking-wider text-black mb-2">
                KATA SANDI ANDA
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

        <!-- Submit Button -->
        <div class="pt-2">
            <button type="submit"
                    class="w-full brutal-btn bg-[#7C3AED] hover:bg-[#6D28D9] text-white py-3.5 px-6 font-mono-code text-xs font-extrabold uppercase tracking-wider cursor-pointer">
                KONFIRMASI & LANJUTKAN →
            </button>
        </div>
    </form>
</x-guest-layout>