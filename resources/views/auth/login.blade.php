<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4 text-accent" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Email -->
        <div>
            <label for="email" class="block text-sm font-medium text-text-muted mb-2">Email</label>
            <input id="email" class="w-full bg-bg-base border border-white/10 rounded-lg p-3 text-white placeholder-text-muted/50 focus:border-accent focus:ring-1 focus:ring-accent outline-none transition-colors" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-400 text-sm" />
        </div>

        <!-- Пароль -->
        <div>
            <label for="password" class="block text-sm font-medium text-text-muted mb-2">Пароль</label>
            <input id="password" class="w-full bg-bg-base border border-white/10 rounded-lg p-3 text-white placeholder-text-muted/50 focus:border-accent focus:ring-1 focus:ring-accent outline-none transition-colors" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-400 text-sm" />
        </div>

        <!-- Запомнить меня -->
        <div class="flex items-center mt-4">
            <input id="remember_me" type="checkbox" class="rounded bg-bg-base border-white/10 text-accent focus:ring-accent" name="remember">
            <label for="remember_me" class="ml-2 text-sm text-text-muted cursor-pointer">Запомнить меня</label>
        </div>

                <div class="flex items-center justify-between mt-6">
            <div class="flex flex-col gap-2">
                @if (Route::has('password.request'))
                    <a class="text-sm text-text-muted hover:text-accent transition-colors underline decoration-accent/30 underline-offset-4" href="{{ route('password.request') }}">
                        Забыли пароль?
                    </a>
                @endif
                
                <!-- Ссылка на регистрацию -->
                <a class="text-sm text-accent hover:text-accent-hover transition-colors font-medium" href="{{ route('register') }}">
                    Нет аккаунта? Зарегистрироваться
                </a>
            </div>

            <button type="submit" class="bg-accent hover:bg-accent-hover text-bg-base font-medium py-2.5 px-6 rounded-lg transition-colors text-sm shadow-glow">
                Войти
            </button>
        </div>
    </form>
</x-guest-layout>