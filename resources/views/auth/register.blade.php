<x-guest-layout>
    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <!-- Имя -->
        <div>
            <label for="name" class="block text-sm font-medium text-text-muted mb-2">Имя</label>
            <input id="name" class="w-full bg-bg-base border border-white/10 rounded-lg p-3 text-white placeholder-text-muted/50 focus:border-accent focus:ring-1 focus:ring-accent outline-none transition-colors" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-400 text-sm" />
        </div>

        <!-- Email -->
        <div>
            <label for="email" class="block text-sm font-medium text-text-muted mb-2">Email</label>
            <input id="email" class="w-full bg-bg-base border border-white/10 rounded-lg p-3 text-white placeholder-text-muted/50 focus:border-accent focus:ring-1 focus:ring-accent outline-none transition-colors" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-400 text-sm" />
        </div>

        <!-- Пароль -->
        <div>
            <label for="password" class="block text-sm font-medium text-text-muted mb-2">Пароль</label>
            <input id="password" class="w-full bg-bg-base border border-white/10 rounded-lg p-3 text-white placeholder-text-muted/50 focus:border-accent focus:ring-1 focus:ring-accent outline-none transition-colors" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-400 text-sm" />
        </div>

        <!-- Подтверждение пароля -->
        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-text-muted mb-2">Подтвердите пароль</label>
            <input id="password_confirmation" class="w-full bg-bg-base border border-white/10 rounded-lg p-3 text-white placeholder-text-muted/50 focus:border-accent focus:ring-1 focus:ring-accent outline-none transition-colors" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-400 text-sm" />
        </div>

        <div class="flex items-center justify-between mt-6">
            <a class="text-sm text-text-muted hover:text-accent transition-colors underline decoration-accent/30 underline-offset-4" href="{{ route('login') }}">
                Уже есть аккаунт?
            </a>

            <button type="submit" class="bg-accent hover:bg-accent-hover text-bg-base font-medium py-2.5 px-6 rounded-lg transition-colors text-sm shadow-glow">
                Зарегистрироваться
            </button>
        </div>
    </form>
</x-guest-layout>