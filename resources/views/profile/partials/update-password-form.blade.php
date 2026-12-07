<section class="space-y-6">
    <header>
        <h2 class="text-lg font-medium text-white">
            {{ __('Смена пароля') }}
        </h2>
        <p class="mt-1 text-sm text-text-muted">
            {{ __('Убедитесь, что ваш аккаунт использует надежный пароль.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('put')

        <div>
            <x-input-label for="update_password_current_password" :value="__('Текущий пароль')" class="text-text-muted" />
            <x-text-input id="update_password_current_password" name="current_password" type="password" class="mt-1 block w-full bg-bg-base border-white/10 text-white focus:border-accent focus:ring-accent" autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="update_password_password" :value="__('Новый пароль')" class="text-text-muted" />
            <x-text-input id="update_password_password" name="password" type="password" class="mt-1 block w-full bg-bg-base border-white/10 text-white focus:border-accent focus:ring-accent" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="update_password_password_confirmation" :value="__('Подтвердите пароль')" class="text-text-muted" />
            <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full bg-bg-base border-white/10 text-white focus:border-accent focus:ring-accent" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="bg-accent hover:bg-accent-hover text-bg-base font-medium py-2.5 px-6 rounded-lg transition-colors text-sm shadow-glow">
                {{ __('Сохранить') }}
            </button>

            @if (session('status') === 'password-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm text-accent">
                    {{ __('Сохранено.') }}
                </p>
            @endif
        </div>
    </form>
</section>