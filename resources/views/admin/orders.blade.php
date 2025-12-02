<x-app-layout>
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-6">Управление заказами</h1>
        
        <!-- Навигация -->
        <div class="mb-6">
            <nav class="flex space-x-4">
                <a href="{{ route('admin.index') }}" 
                   class="bg-gray-200 text-gray-700 px-4 py-2 rounded hover:bg-gray-300">Главная</a>
                <a href="{{ route('admin.orders') }}" 
                   class="bg-blue-500 text-white px-4 py-2 rounded">Заказы</a>
                <a href="{{ route('admin.users') }}" 
                   class="bg-gray-200 text-gray-700 px-4 py-2 rounded hover:bg-gray-300">Пользователи</a>
            </nav>
        </div>
        
        <!-- Фильтры -->
        <div class="mb-6 bg-white rounded-lg shadow-md p-4">
            <div class="flex flex-wrap gap-4">
                <a href="{{ route('admin.orders') }}" 
                   class="px-4 py-2 rounded {{ !$status ? 'bg-blue-500 text-white' : 'bg-gray-200 text-gray-700' }}">
                    Все
                </a>
                <a href="{{ route('admin.orders', ['status' => 'Новая']) }}" 
                   class="px-4 py-2 rounded {{ $status == 'Новая' ? 'bg-blue-500 text-white' : 'bg-gray-200 text-gray-700' }}">
                    Новые
                </a>
                <a href="{{ route('admin.orders', ['status' => 'В работе']) }}" 
                   class="px-4 py-2 rounded {{ $status == 'В работе' ? 'bg-blue-500 text-white' : 'bg-gray-200 text-gray-700' }}">
                    В работе
                </a>
                <a href="{{ route('admin.orders', ['status' => 'Отменена']) }}" 
                   class="px-4 py-2 rounded {{ $status == 'Отменена' ? 'bg-blue-500 text-white' : 'bg-gray-200 text-gray-700' }}">
                    Отмененные
                </a>
            </div>
        </div>
        
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif
        
        <!-- Таблица заказов -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            @if($orders->isEmpty())
                <div class="p-8 text-center">
                    <p class="text-gray-500">Заказов не найдено</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Пользователь</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Сумма</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Статус</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Дата</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Действия</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($orders as $order)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">#{{ $order->id }}</td>
                                <td class="px-6 py-4">
                                    <div class="font-medium">{{ $order->user->name }}</div>
                                    <div class="text-sm text-gray-500">{{ $order->customer_name }}</div>
                                    <div class="text-sm text-gray-500">{{ $order->address }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    {{ $order->total }} руб.<br>
                                    <small class="text-gray-500">{{ $order->items->count() }} товаров</small>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" onchange="this.form.submit()" 
                                                class="text-sm border rounded px-2 py-1
                                                       {{ $order->status == 'Новая' ? 'bg-blue-100 text-blue-800' : '' }}
                                                       {{ $order->status == 'В работе' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                                       {{ $order->status == 'Отменена' ? 'bg-red-100 text-red-800' : '' }}">
                                            <option value="Новая" {{ $order->status == 'Новая' ? 'selected' : '' }}>Новая</option>
                                            <option value="В работе" {{ $order->status == 'В работе' ? 'selected' : '' }}>В работе</option>
                                            <option value="Отменена" {{ $order->status == 'Отменена' ? 'selected' : '' }}>Отменена</option>
                                        </select>
                                    </form>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $order->created_at->format('d.m.Y H:i') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <a href="{{ route('orders.show', $order) }}" 
                                       class="text-blue-500 hover:text-blue-700 mr-3">Просмотр</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
        
        <!-- Пагинация -->
        <div class="mt-4">
            {{ $orders->links() }}
        </div>
    </div>
</x-app-layout>