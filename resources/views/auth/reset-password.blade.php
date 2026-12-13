<x-guest-layout>
    <!-- Header Form -->
    <div class="mb-6 pb-4 border-b-2 border-black">
        <span class="inline-block bg-[#F7F796] text-black border-2 border-black px-2.5 py-0.5 font-mono-code text-[10px] font-extrabold uppercase tracking-wider mb-2">
            PEMULIHAN // KATA SANDI BARU
        </span>
        <h2 class="font-display text-2xl uppercase tracking-tight text-black">
            ATUR ULANG KATA SANDI
        </h2>
        <p class="mt-2 font-mono-code text-xs text-zinc-700 leading-relaxed">
            Buat kata sandi baru yang kuat untuk mengamankan kembali akun portal SIKMA Anda.
        </p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div>
            <label for="email" class="block font-mono-code text-xs font-extrabold uppercase tracking-wider text-black mb-2">
                ALAMAT EMAIL
            </label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email', $request->email) }}"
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
                KATA SANDI BARU
            </label>
            <input
                id="password"
                type="password"
                name="password"
                required
                autocomplete="new-password"
                placeholder="Minimal 8 karakter"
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

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="block font-mono-code text-xs font-extrabold uppercase tracking-wider text-black mb-2">
                KONFIRMASI KATA SANDI BARU
            </label>
            <input
                id="password_confirmation"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
                placeholder="Ulangi kata sandi baru"
                class="w-full bg-white border-2 border-black px-4 py-3 text-sm font-medium text-black focus:outline-none focus:bg-[#F7F796]/30 focus:shadow-[4px_4px_0px_#000] transition"
            />
            @if ($errors->get('password_confirmation'))
                <ul class="mt-2 font-mono-code text-xs font-bold text-red-600 space-y-1">
                    @foreach ((array) $errors->get('password_confirmation') as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            @endif
        </div>

        <!-- Submit Button -->
        <div class="pt-2">
            <button type="submit"
                    class="w-full brutal-btn bg-[#A3E635] hover:bg-[#93d626] text-black py-3.5 px-6 font-mono-code text-xs font-extrabold uppercase tracking-wider cursor-pointer">
                SIMPAN PASSWORD BARU →
            </button>
        </div>
    </form>
</x-guest-layout>