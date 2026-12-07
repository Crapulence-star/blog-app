@extends('layouts.public')

@section('content')
<div class="max-w-5xl mx-auto py-12 px-6">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
            <div>
                <h1 class="font-serif text-3xl text-white">Пользователи</h1>
            </div>
            
            <!-- Красивая кнопка возврата -->
            <a href="{{ route('admin.dashboard') }}" class="text-accent hover:underline text-sm bg-bg-card px-4 py-2 rounded-lg border border-white/5 transition flex items-center gap-2">
                <span>←</span> В панель
            </a>
        </div>

    @if(session('success')) <div class="bg-green-500/20 text-green-300 p-4 rounded-lg mb-6">{{ session('success') }}</div> @endif
    @if(session('error')) <div class="bg-red-500/20 text-red-300 p-4 rounded-lg mb-6">{{ session('error') }}</div> @endif

    <div class="bg-bg-card rounded-xl border border-white/10 overflow-hidden shadow-soft">
        <table class="w-full text-left text-sm">
            <thead class="bg-white/5 text-text-muted">
                <tr>
                    <th class="p-4 font-medium">Имя</th>
                    <th class="p-4 font-medium">Email</th>
                    <th class="p-4 font-medium">Роль</th>
                    <th class="p-4 font-medium text-right">Выдать права</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @foreach($users as $user)
                <tr class="hover:bg-white/5 transition">
                    <td class="p-4 text-white">{{ $user->name }}</td>
                    <td class="p-4 text-text-muted">{{ $user->email }}</td>
                    <td class="p-4">
                        <span class="px-2 py-1 rounded text-xs {{ $user->role === 'admin' ? 'bg-accent/20 text-accent' : 'bg-white/10 text-text-muted' }}">
                            {{ $user->role === 'admin' ? 'Админ' : 'Читатель' }}
                        </span>
                    </td>
                    <td class="p-4 text-right">
                        @if($user->id !== auth()->id())
                            <form action="{{ route('admin.users.updateRole', $user) }}" method="POST" class="inline-flex items-center gap-2">
                                @csrf @method('PATCH')
                                <select name="role" class="bg-bg-base border border-white/10 rounded p-1 text-sm text-white focus:border-accent outline-none">
                                    <option value="reader" {{ $user->role === 'reader' ? 'selected' : '' }}>Читатель</option>
                                    <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Админ</option>
                                </select>
                                <button type="submit" class="bg-accent hover:bg-accent-hover text-bg-base px-3 py-1 rounded text-xs font-medium transition-colors">ОК</button>
                            </form>
                        @else
                            <span class="text-text-muted text-xs italic">Это вы</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $users->links() }}</div>
</div>
@endsection