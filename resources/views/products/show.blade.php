<x-app-layout>
    <div class="container mx-auto px-4 py-6">
        <!-- Хлебные крошки -->
        <div class="mb-6">
            <nav class="flex text-sm text-gray-600">
                <a href="{{ route('products.index') }}" class="hover:text-blue-600">Главная</a>
                <span class="mx-2">/</span>
                @if($product->category)
                    <a href="{{ route('products.index', ['category' => $product->category_id]) }}" class="hover:text-blue-600">
                        {{ $product->category->name }}
                    </a>
                    <span class="mx-2">/</span>
                @endif
                <span class="text-gray-900 font-medium">{{ Str::limit($product->name, 50) }}</span>
            </nav>
        </div>
        
        <!-- Основная информация о товаре -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Галерея изображений -->
                <div>
                    @if($product->image)
                        <div class="mb-4">
                            <img src="{{ $product->image }}" alt="{{ $product->name }}" 
                                 class="w-full rounded-lg">
                        </div>
                    @else
                        <div class="w-full h-64 bg-gray-100 rounded-lg flex items-center justify-center mb-4">
                            <span class="text-gray-400">Нет изображения</span>
                        </div>
                    @endif
                    
                    <!-- Миниатюры (заглушка) -->
                    <div class="flex space-x-2">
                        @for($i = 0; $i < 3; $i++)
                            <div class="w-20 h-20 bg-gray-100 rounded border"></div>
                        @endfor
                    </div>
                </div>
                
                <!-- Информация о товаре -->
                <div>
                    <h1 class="text-2xl md:text-3xl font-bold text-gray-900 mb-4">{{ $product->name }}</h1>
                    
                    <!-- Артикул и рейтинг -->
                    <div class="flex items-center space-x-6 mb-6">
                        <div class="text-gray-600">
                            Артикул: <span class="font-medium">#{{ $product->id }}</span>
                        </div>
                        <div class="flex items-center">
                            <div class="flex text-yellow-400">
                                ★★★★★
                            </div>
                            <span class="text-gray-600 ml-2">4.8 ({{ rand(50, 500) }} отзывов)</span>
                        </div>
                    </div>
                    
                    <!-- Цена -->
                    <div class="mb-6">
                        <div class="price text-3xl">{{ number_format($product->price, 0, '', ' ') }} ₽</div>
                        @if($product->price < 100000)
                            <div class="old-price">Старая цена: {{ number_format($product->price * 1.1, 0, '', ' ') }} ₽</div>
                        @endif
                        <div class="text-green-600 font-medium mt-2">В наличии: {{ $product->quantity }} шт.</div>
                    </div>
                    
                    <!-- Характеристики -->
                    <div class="mb-6">
                        <h3 class="font-semibold text-gray-900 mb-3">Основные характеристики</h3>
                        <div class="space-y-2">
                            @if($product->category)
                                <div class="flex">
                                    <span class="w-1/3 text-gray-600">Категория:</span>
                                    <span class="w-2/3">{{ $product->category->name }}</span>
                                </div>
                            @endif
                            <div class="flex">
                                <span class="w-1/3 text-gray-600">В наличии:</span>
                                <span class="w-2/3">{{ $product->quantity }} шт.</span>
                            </div>
                            <div class="flex">
                                <span class="w-1/3 text-gray-600">Гарантия:</span>
                                <span class="w-2/3">12 месяцев</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Форма покупки -->
                    @auth
                        <form action="{{ route('cart.add', $product) }}" method="POST" class="mb-6">
                            @csrf
                            <div class="flex items-center space-x-4 mb-4">
                                <label class="font-medium">Количество:</label>
                                <div class="flex items-center border rounded-lg">
                                    <button type="button" onclick="changeQuantity(-1)" class="px-3 py-2">-</button>
                                    <input type="number" name="quantity" id="quantity" value="1" min="1" max="{{ $product->quantity }}"
                                           class="w-16 text-center border-x py-2">
                                    <button type="button" onclick="changeQuantity(1)" class="px-3 py-2">+</button>
                                </div>
                                <span class="text-gray-600">Макс: {{ $product->quantity }} шт.</span>
                            </div>
                            
                            <div class="flex space-x-4">
                                <button type="submit" class="btn-dns-primary flex-1 !py-4">
                                    🛒 Добавить в корзину
                                </button>
                                <button type="button" class="btn-dns-secondary !py-4 px-6">
                                    ❤️
                                </button>
                            </div>
                        </form>
                    @else
                        <div class="mb-6">
                            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-4">
                                <p class="text-yellow-800">
                                    <a href="{{ route('login') }}" class="font-medium hover:underline">Войдите</a>, 
                                    чтобы добавить товар в корзину
                                </p>
                            </div>
                            <a href="{{ route('login') }}" class="btn-dns-primary !py-4 w-full text-center block">
                                Войти и купить
                            </a>
                        </div>
                    @endauth
                    
                    <!-- Доставка и оплата -->
                    <div class="border-t pt-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="flex items-start">
                                <div class="text-green-600 mr-3">✓</div>
                                <div>
                                    <div class="font-medium">Быстрая доставка</div>
                                    <div class="text-sm text-gray-600">1-2 дня по Москве</div>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <div class="text-green-600 mr-3">✓</div>
                                <div>
                                    <div class="font-medium">Оплата картой</div>
                                    <div class="text-sm text-gray-600">VISA, MasterCard, МИР</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Описание -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Описание товара</h2>
            <div class="prose max-w-none">
                {{ $product->description }}
            </div>
        </div>
        
        <!-- Характеристики (расширенные) -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Технические характеристики</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach([
                    ['Производитель', 'Apple/Samsung/и т.д.'],
                    ['Модель', $product->name],
                    ['Гарантия', '12 месяцев'],
                    ['Страна производства', 'Китай'],
                    ['Вес', '0.5 кг'],
                    ['Размеры', '15 × 8 × 1 см'],
                ] as $spec)
                    <div class="flex border-b py-2">
                        <span class="w-1/2 text-gray-600">{{ $spec[0] }}:</span>
                        <span class="w-1/2">{{ $spec[1] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
        
        <!-- Похожие товары -->
        <div class="mt-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Похожие товары</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach($similarProducts as $similar)
                    <a href="{{ route('products.show', $similar) }}" class="bg-white rounded-lg shadow-sm p-4 hover:shadow-md transition">
                        @if($similar->image)
                            <img src="{{ $similar->image }}" alt="{{ $similar->name }}" 
                                 class="w-full h-32 object-cover rounded mb-3">
                        @endif
                        <h3 class="font-medium text-gray-900 mb-2 line-clamp-2">{{ $similar->name }}</h3>
                        <div class="price">{{ number_format($similar->price, 0, '', ' ') }} ₽</div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <script>
        function changeQuantity(delta) {
            const input = document.getElementById('quantity');
            let value = parseInt(input.value) + delta;
            value = Math.max(1, Math.min(value, {{ $product->quantity }}));
            input.value = value;
        }
    </script>
    
    @php
        // Получаем похожие товары из той же категории
        $similarProducts = \App\Models\Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->limit(4)
            ->get();
    @endphp
</x-app-layout>