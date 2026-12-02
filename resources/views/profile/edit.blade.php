@extends('layouts.public')

@section('content')
<div class="max-w-4xl mx-auto py-12 px-6">
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="font-serif text-3xl text-white">Настройки профиля</h1>
            <p class="text-text-muted text-sm mt-1">Обновите ваши данные и настройки безопасности.</p>
        </div>
        <a href="{{ route('profile.show', auth()->user()->username) }}" class="text-accent hover:underline text-sm">← Вернуться в профиль</a>
    </div>

    <!-- Контейнер в стиле сайта -->
    <div class="bg-bg-card border border-white/10 p-8 rounded-2xl shadow-soft space-y-8">
        
        <!-- 1. Обновление информации (Аватарка, Имя, Никнейм, Email) -->
        @include('profile.partials.update-profile-information-form')

        <hr class="border-white/5">

        <!-- 2. Смена пароля -->
        @include('profile.partials.update-password-form')

        <hr class="border-white/5">

        <!-- 3. Удаление аккаунта -->
        @include('profile.partials.delete-user-form')
    </div>
</div>
@endsection