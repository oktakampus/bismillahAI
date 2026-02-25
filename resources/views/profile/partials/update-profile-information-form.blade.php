<section>
    <header class="mb-6">
        <h2 class="text-lg font-bold text-gray-900 dark:text-white uppercase tracking-tight transition-colors">
            {{ __('Informasi Dasar') }}
        </h2>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400 font-medium transition-colors">
            {{ __("Perbarui nama profil dan alamat email utama akun Anda.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-6">
        @csrf
        @method('patch')

        {{-- NAMA --}}
        <div>
            <label for="name" class="block text-xs font-black text-gray-700 dark:text-gray-400 uppercase tracking-widest mb-2 ml-1 transition-colors">
                {{ __('Nama Lengkap') }}
            </label>
            <input id="name" name="name" type="text" 
                class="w-full px-4 py-3 bg-white dark:bg-[#0f141f] border-2 border-gray-300 dark:border-gray-700 focus:border-indigo-600 dark:focus:border-indigo-500 focus:ring-0 rounded-xl text-gray-800 dark:text-gray-200 font-medium transition-all shadow-sm placeholder-gray-400 dark:placeholder-gray-600"
                value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        {{-- EMAIL --}}
        <div>
            <label for="email" class="block text-xs font-black text-gray-700 dark:text-gray-400 uppercase tracking-widest mb-2 ml-1 transition-colors">
                {{ __('Alamat Email') }}
            </label>
            <input id="email" name="email" type="email" 
                class="w-full px-4 py-3 bg-white dark:bg-[#0f141f] border-2 border-gray-300 dark:border-gray-700 focus:border-indigo-600 dark:focus:border-indigo-500 focus:ring-0 rounded-xl text-gray-800 dark:text-gray-200 font-medium transition-all shadow-sm placeholder-gray-400 dark:placeholder-gray-600"
                value="{{ old('email', $user->email) }}" required autocomplete="username">
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-4 p-4 bg-amber-50 dark:bg-amber-900/10 border-l-4 border-amber-400 dark:border-amber-500 rounded-r-xl shadow-sm transition-colors">
                    <p class="text-sm text-amber-800 dark:text-amber-400 font-bold">
                        {{ __('Email Anda belum diverifikasi.') }}
                    </p>
                    <button form="send-verification" class="mt-1 text-xs font-bold text-amber-600 dark:text-amber-500 hover:text-amber-800 dark:hover:text-amber-400 underline uppercase tracking-tighter transition-colors">
                        {{ __('Klik di sini untuk kirim ulang email verifikasi.') }}
                    </button>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-bold text-xs text-green-600 dark:text-green-400 italic">
                            {{ __('Link verifikasi baru telah dikirim ke email Anda.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        {{-- ACTION BUTTON --}}
        <div class="flex items-center gap-4 pt-2">
            <button type="submit" 
                class="bg-indigo-600 hover:bg-indigo-800 dark:bg-indigo-500 dark:hover:bg-indigo-600 text-white font-black py-3 px-8 rounded-xl transition-all shadow-lg shadow-indigo-100 dark:shadow-none hover:shadow-indigo-300 dark:hover:shadow-indigo-900/40 active:scale-[0.98] uppercase tracking-widest text-xs">
                {{ __('Simpan Perubahan') }}
            </button>

            @if (session('status') === 'profile-updated')
                <div
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 3000)"
                    class="flex items-center text-sm font-bold text-green-600 dark:text-green-400"
                >
                    <svg class="w-5 h-5 mr-1" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    {{ __('Berhasil diperbarui.') }}
                </div>
            @endif
        </div>
    </form>
</section>