<x-app-layout>
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-6">Мои заказы</h1>
        
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif
        
        @if($orders->isEmpty())
            <div class="bg-gray-100 rounded-lg p-8 text-center">
                <p class="text-xl text-gray-600 mb-4">У вас еще нет заказов</p>
                <a href="{{ route('products.index') }}" class="bg-blue-500 text-white px-6 py-3 rounded-lg hover:bg-blue-600">
                    Перейти к покупкам
                </a>
            </div>
        @else
            <div class="space-y-6">
                @foreach($orders as $order)
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h3 class="text-lg font-semibold">Заказ #{{ $order->id }}</h3>
                                <p class="text-gray-600">от {{ $order->created_at->format('d.m.Y H:i') }}</p>
                            </div>
                            <div class="text-right">
                                <span class="inline-block px-3 py-1 rounded-full text-sm font-semibold 
                                    {{ $order->status == 'Новая' ? 'bg-blue-100 text-blue-800' : '' }}
                                    {{ $order->status == 'В работе' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                    {{ $order->status == 'Отменена' ? 'bg-red-100 text-red-800' : '' }}">
                                    {{ $order->status }}
                                </span>
                                <p class="text-xl font-bold mt-2">{{ $order->total }} руб.</p>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <p><strong>Получатель:</strong> {{ $order->customer_name }}</p>
                                <p><strong>Адрес:</strong> {{ $order->address }}</p>
                            </div>
                            <div>
                                <p><strong>Оплата:</strong> {{ $order->payment_method }}</p>
                                <p><strong>Доставка:</strong> 
                                    {{ $order->delivery_method == 'courier' ? 'Курьерская доставка' : 'Самовывоз' }}
                                </p>
                            </div>
                        </div>
                        
                        <!-- Товары в заказе -->
                        <div class="border-t pt-4">
                            <h4 class="font-semibold mb-2">Товары:</h4>
                            @foreach($order->items as $item)
                                <div class="flex justify-between items-center py-2">
                                    <div>
                                        <p class="font-medium">{{ $item->product->name }}</p>
                                        <p class="text-sm text-gray-600">{{ $item->quantity }} × {{ $item->price }} руб.</p>
                                    </div>
                                    <span class="font-semibold">{{ $item->quantity * $item->price }} руб.</span>
                                </div>
                            @endforeach
                        </div>
                        
                        @if($order->promo_code)
                            <div class="border-t pt-4">
                                <p><strong>Промокод:</strong> {{ $order->promo_code }}</p>
                                @if($order->discount_amount > 0)
                                    <p><strong>Скидка:</strong> {{ $order->discount_amount }} руб.</p>
                                @endif
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
            
            <!-- Пагинация -->
            <div class="mt-8">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
</x-app-layout>