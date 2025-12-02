<x-app-layout>
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-6">Управление пользователями</h1>
        
        <!-- Навигация -->
        <div class="mb-6">
            <nav class="flex space-x-4">
                <a href="{{ route('admin.index') }}" 
                   class="bg-gray-200 text-gray-700 px-4 py-2 rounded hover:bg-gray-300">Главная</a>
                <a href="{{ route('admin.orders') }}" 
                   class="bg-gray-200 text-gray-700 px-4 py-2 rounded hover:bg-gray-300">Заказы</a>
                <a href="{{ route('admin.users') }}" 
                   class="bg-blue-500 text-white px-4 py-2 rounded">Пользователи</a>
            </nav>
        </div>
        
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif
        
        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif
        
        <!-- Таблица пользователей -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Имя</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Роль</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Заказов</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Дата регистрации</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Действия</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($users as $user)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $user->id }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="font-medium">{{ $user->name }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $user->email }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <form action="{{ route('admin.users.role', $user) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <select name="role" onchange="this.form.submit()" 
                                            class="text-sm border rounded px-2 py-1
                                                   {{ $user->role == 'admin' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                                   {{ $user->role == 'seller' ? 'bg-blue-100 text-blue-800' : '' }}
                                                   {{ $user->role == 'user' ? 'bg-gray-100 text-gray-800' : '' }}">
                                        <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>Пользователь</option>
                                        <option value="seller" {{ $user->role == 'seller' ? 'selected' : '' }}>Продавец</option>
                                        <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Администратор</option>
                                    </select>
                                </form>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $user->orders_count }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $user->created_at->format('d.m.Y') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($user->id !== auth()->id())
                                    <form action="{{ route('admin.users.delete', $user) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="text-red-500 hover:text-red-700"
                                                onclick="return confirm('Удалить пользователя {{ $user->name }}?')">
                                            Удалить
                                        </button>
                                    </form>
                                @else
                                    <span class="text-gray-400">Текущий пользователь</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Пагинация -->
        <div class="mt-4">
            {{ $users->links() }}
        </div>
    </div>
</x-app-layout>