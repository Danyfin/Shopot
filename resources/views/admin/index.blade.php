<x-app-layout>
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-6">Панель администратора</h1>
        
        <!-- Навигация -->
        <div class="mb-6">
            <nav class="flex space-x-4">
                <a href="{{ route('admin.index') }}" 
                   class="bg-blue-500 text-white px-4 py-2 rounded">Главная</a>
                <a href="{{ route('admin.orders') }}" 
                   class="bg-gray-200 text-gray-700 px-4 py-2 rounded hover:bg-gray-300">Заказы</a>
                <a href="{{ route('admin.users') }}" 
                   class="bg-gray-200 text-gray-700 px-4 py-2 rounded hover:bg-gray-300">Пользователи</a>
            </nav>
        </div>
        
        <!-- Статистика -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-600 mb-2">Пользователи</h3>
                <p class="text-3xl font-bold">{{ $stats['users_count'] }}</p>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-600 mb-2">Товары</h3>
                <p class="text-3xl font-bold">{{ $stats['products_count'] }}</p>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-600 mb-2">Заказы</h3>
                <p class="text-3xl font-bold">{{ $stats['orders_count'] }}</p>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-600 mb-2">Выручка</h3>
                <p class="text-3xl font-bold text-green-600">{{ $stats['total_revenue'] }} руб.</p>
            </div>
        </div>
        
        <!-- Последние заказы -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-semibold mb-4">Последние заказы</h2>
            
            @if($recent_orders->isEmpty())
                <p class="text-gray-500">Нет заказов</p>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Пользователь</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Сумма</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Статус</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Дата</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($recent_orders as $order)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <a href="{{ route('admin.orders') . '?search=' . $order->id }}" 
                                       class="text-blue-500 hover:text-blue-700">
                                        #{{ $order->id }}
                                    </a>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    {{ $order->user->name }}<br>
                                    <small class="text-gray-500">{{ $order->user->email }}</small>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $order->total }} руб.</td>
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
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>