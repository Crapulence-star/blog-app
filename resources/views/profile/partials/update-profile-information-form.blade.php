<section>
    <header>
        <h2 class="text-lg font-medium text-white">
            {{ __('Информация профиля') }}
        </h2>
        <p class="mt-1 text-sm text-text-muted">
            {{ __("Обновите информацию о вашем аккаунте и аватарку.") }}
        </p>
    </header>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6" enctype="multipart/form-data">
        @csrf
        @method('patch')

        <!-- Аватарка -->
        <div>
            <x-input-label for="avatar" :value="__('Аватарка')" class="text-text-muted" />
            <div class="flex items-center gap-4 mt-2">
                @if($user->avatar)
                    <img src="{{ $user->avatar }}" alt="Аватар" class="w-16 h-16 rounded-full object-cover border border-white/10">
                @else
                    <div class="w-16 h-16 rounded-full bg-accent/20 flex items-center justify-center text-accent text-2xl font-serif border border-white/10">
                        {{ mb_substr($user->name, 0, 1) }}
                    </div>
                @endif
                <input id="avatar" name="avatar" type="file" class="block w-full text-sm text-text-muted file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-accent/20 file:text-accent hover:file:bg-accent/30" />
            </div>
            <x-input-error class="mt-2" :messages="$errors->get('avatar')" />
        </div>

        <!-- Имя -->
        <div>
            <x-input-label for="name" :value="__('Имя')" class="text-text-muted" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full bg-bg-base border-white/10 text-white focus:border-accent focus:ring-accent" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <!-- Уникальный Nickname (username) -->
        <div>
            <x-input-label for="username" :value="__('Уникальный никнейм (ссылка)')" class="text-text-muted" />
            <div class="flex items-center mt-1">
                <span class="bg-white/5 border border-r-0 border-white/10 rounded-l-lg px-3 py-2 text-text-muted text-sm">/author/</span>
                <input id="username" name="username" type="text" class="block w-full bg-bg-base border border-white/10 rounded-r-lg py-2 px-3 text-white focus:border-accent focus:ring-accent outline-none" value="{{ old('username', $user->username) }}" required>
            </div>
            <x-input-error class="mt-2" :messages="$errors->get('username')" />
        </div>

        <!-- Email -->
        <div>
            <x-input-label for="email" :value="__('Email')" class="text-text-muted" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full bg-bg-base border-white/10 text-white focus:border-accent focus:ring-accent" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="bg-accent hover:bg-accent-hover text-bg-base font-medium py-2.5 px-6 rounded-lg transition-colors text-sm shadow-glow">
                {{ __('Сохранить') }}
            </button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm text-accent">
                    {{ __('Сохранено.') }}
                </p>
            @endif
        </div>
    </form>
</section>