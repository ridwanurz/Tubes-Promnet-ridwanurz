<section>
    <header>
        <h2 class="font-display text-xl uppercase tracking-tight text-black">
            PERBARUI KATA SANDI
        </h2>

        <p class="mt-2 font-mono-code text-xs text-zinc-700 leading-relaxed">
            Pastikan akun Anda menggunakan kata sandi yang panjang dan acak agar tetap aman.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-5">
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" class="block font-mono-code text-xs font-extrabold uppercase tracking-wider text-black mb-2">
                KATA SANDI SAAT INI
            </label>
            <input
                id="update_password_current_password"
                name="current_password"
                type="password"
                autocomplete="current-password"
                class="w-full bg-white border-2 border-black px-4 py-3 text-sm font-medium text-black focus:outline-none focus:bg-[#F7F796]/30 focus:shadow-[4px_4px_0px_#000] transition"
            />
            @if ($errors->updatePassword->get('current_password'))
                <ul class="mt-2 font-mono-code text-xs font-bold text-red-600 space-y-1">
                    @foreach ((array) $errors->updatePassword->get('current_password') as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div>
            <label for="update_password_password" class="block font-mono-code text-xs font-extrabold uppercase tracking-wider text-black mb-2">
                KATA SANDI BARU
            </label>
            <input
                id="update_password_password"
                name="password"
                type="password"
                autocomplete="new-password"
                class="w-full bg-white border-2 border-black px-4 py-3 text-sm font-medium text-black focus:outline-none focus:bg-[#F7F796]/30 focus:shadow-[4px_4px_0px_#000] transition"
            />
            @if ($errors->updatePassword->get('password'))
                <ul class="mt-2 font-mono-code text-xs font-bold text-red-600 space-y-1">
                    @foreach ((array) $errors->updatePassword->get('password') as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div>
            <label for="update_password_password_confirmation" class="block font-mono-code text-xs font-extrabold uppercase tracking-wider text-black mb-2">
                KONFIRMASI KATA SANDI BARU
            </label>
            <input
                id="update_password_password_confirmation"
                name="password_confirmation"
                type="password"
                autocomplete="new-password"
                class="w-full bg-white border-2 border-black px-4 py-3 text-sm font-medium text-black focus:outline-none focus:bg-[#F7F796]/30 focus:shadow-[4px_4px_0px_#000] transition"
            />
            @if ($errors->updatePassword->get('password_confirmation'))
                <ul class="mt-2 font-mono-code text-xs font-bold text-red-600 space-y-1">
                    @foreach ((array) $errors->updatePassword->get('password_confirmation') as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div class="pt-3 border-t-2 border-black flex items-center gap-4">
            <button type="submit"
                    class="brutal-btn bg-[#A3E635] hover:bg-[#93d626] text-black px-6 py-3 font-mono-code text-xs font-extrabold uppercase tracking-wider cursor-pointer">
                SIMPAN PASSWORD →
            </button>

            @if (session('status') === 'password-updated')
                <span
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="bg-[#A3E635] text-black border-2 border-black px-3 py-1 font-mono-code text-xs font-extrabold uppercase"
                >
                    ✓ TERSIMPAN
                </span>
            @endif
        </div>
    </form>
</section>