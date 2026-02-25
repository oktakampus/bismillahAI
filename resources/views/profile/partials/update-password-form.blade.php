<section>
    <header class="mb-6">
        <h2 class="text-lg font-bold text-gray-900 dark:text-white uppercase tracking-tight transition-colors">
            {{ __('Keamanan Kata Sandi') }}
        </h2>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400 font-medium transition-colors">
            {{ __('Gunakan kata sandi yang kuat dan acak untuk menjaga keamanan akun Anda.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="space-y-6">
        @csrf
        @method('put')

        {{-- PASSWORD SAAT INI --}}
        <div>
            <label for="update_password_current_password" class="block text-xs font-black text-gray-700 dark:text-gray-400 uppercase tracking-widest mb-2 ml-1 transition-colors">
                {{ __('Kata Sandi Saat Ini') }}
            </label>
            <input id="update_password_current_password" name="current_password" type="password" 
                class="w-full px-4 py-3 bg-white dark:bg-[#0f141f] border-2 border-gray-300 dark:border-gray-700 focus:border-indigo-600 dark:focus:border-indigo-500 focus:ring-0 rounded-xl text-gray-800 dark:text-gray-200 font-medium transition-all shadow-sm placeholder-gray-400 dark:placeholder-gray-600"
                autocomplete="current-password" placeholder="••••••••">
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        {{-- PASSWORD BARU --}}
        <div>
            <label for="update_password_password" class="block text-xs font-black text-gray-700 dark:text-gray-400 uppercase tracking-widest mb-2 ml-1 transition-colors">
                {{ __('Kata Sandi Baru') }}
            </label>
            <input id="update_password_password" name="password" type="password" 
                class="w-full px-4 py-3 bg-white dark:bg-[#0f141f] border-2 border-gray-300 dark:border-gray-700 focus:border-indigo-600 dark:focus:border-indigo-500 focus:ring-0 rounded-xl text-gray-800 dark:text-gray-200 font-medium transition-all shadow-sm placeholder-gray-400 dark:placeholder-gray-600"
                autocomplete="new-password" placeholder="Minimal 8 karakter">
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        {{-- KONFIRMASI PASSWORD --}}
        <div>
            <label for="update_password_password_confirmation" class="block text-xs font-black text-gray-700 dark:text-gray-400 uppercase tracking-widest mb-2 ml-1 transition-colors">
                {{ __('Konfirmasi Kata Sandi Baru') }}
            </label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password" 
                class="w-full px-4 py-3 bg-white dark:bg-[#0f141f] border-2 border-gray-300 dark:border-gray-700 focus:border-indigo-600 dark:focus:border-indigo-500 focus:ring-0 rounded-xl text-gray-800 dark:text-gray-200 font-medium transition-all shadow-sm placeholder-gray-400 dark:placeholder-gray-600"
                autocomplete="new-password" placeholder="Ulangi kata sandi baru">
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        {{-- ACTION BUTTON --}}
        <div class="flex items-center gap-4 pt-2">
            <button type="submit" 
                class="bg-indigo-600 hover:bg-indigo-800 dark:bg-indigo-500 dark:hover:bg-indigo-600 text-white font-black py-3 px-8 rounded-xl transition-all shadow-lg shadow-indigo-100 dark:shadow-none hover:shadow-indigo-300 dark:hover:shadow-indigo-900/40 active:scale-[0.98] uppercase tracking-widest text-xs">
                {{ __('Perbarui Password') }}
            </button>

            @if (session('status') === 'password-updated')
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
                    {{ __('Berhasil disimpan.') }}
                </div>
            @endif
        </div>
    </form>
</section>