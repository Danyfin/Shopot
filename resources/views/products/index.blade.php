<x-app-layout>
    <div class="container mx-auto px-4 py-6">
        <!-- Хлебные крошки -->
        <div class="mb-6">
            <nav class="flex text-sm text-gray-600">
                <a href="{{ route('products.index') }}" class="hover:text-blue-600">Главная</a>
                <span class="mx-2">/</span>
                <span class="text-gray-900 font-medium">Каталог товаров</span>
            </nav>
        </div>
        
        <!-- Заголовок и фильтры -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6">
            <h1 class="text-2xl md:text-3xl font-bold text-gray-900 mb-4 md:mb-0">Каталог товаров</h1>
            
            <!-- Сортировка -->
            <div class="flex items-center space-x-4">
                <span class="text-gray-600">Сортировать:</span>
                <select class="border rounded-lg px-3 py-2">
                    <option>По популярности</option>
                    <option>По цене (дешевле)</option>
                    <option>По цене (дороже)</option>
                    <option>По новизне</option>
                </select>
            </div>
        </div>
        
        <!-- Поиск и фильтры -->
        <div class="bg-white rounded-lg shadow-sm p-4 mb-6">
            <form action="{{ route('products.index') }}" method="GET" class="flex flex-col md:flex-row space-y-4 md:space-y-0 md:space-x-4">
                <input type="text" name="search" placeholder="Поиск по названию или описанию..." 
                       value="{{ request('search') }}" 
                       class="flex-1 px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                
                <select name="category" class="px-4 py-3 border rounded-lg">
                    <option value="">Все категории</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                
                <button type="submit" class="btn-dns-primary whitespace-nowrap">
                    Найти
                </button>
                
                @if(request()->has('search') || request()->has('category'))
                    <a href="{{ route('products.index') }}" class="btn-dns-secondary whitespace-nowrap">
                        Сбросить
                    </a>
                @endif
            </form>
        </div>
        
        <!-- Сетка товаров -->
        @if($products->isEmpty())
            <div class="bg-white rounded-lg shadow-sm p-8 text-center">
                <div class="text-4xl mb-4">😕</div>
                <h3 class="text-xl font-semibold mb-2">Товары не найдены</h3>
                <p class="text-gray-600 mb-4">Попробуйте изменить параметры поиска</p>
                <a href="{{ route('products.index') }}" class="btn-dns-primary">Вернуться в каталог</a>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach($products as $product)
                    <div class="bg-white rounded-lg shadow-sm hover:shadow-md transition-shadow duration-300">
                        <!-- Изображение товара -->
                        <div class="relative">
                            <a href="{{ route('products.show', $product) }}">
                                @if($product->image)
                                    <img src="{{ $product->image }}" alt="{{ $product->name }}" 
                                         class="w-full h-48 object-cover rounded-t-lg">
                                @else
                                    <div class="w-full h-48 bg-gray-100 rounded-t-lg flex items-center justify-center">
                                        <span class="text-gray-400">Нет изображения</span>
                                    </div>
                                @endif
                            </a>
                            
                            <!-- Бейдж категории -->
                            @if($product->category)
                                <div class="absolute top-2 left-2 bg-blue-600 text-white text-xs px-2 py-1 rounded">
                                    {{ $product->category->name }}
                                </div>
                            @endif
                            
                            <!-- Бейдж акции (можно добавить логику) -->
                            @if($product->price < 50000)
                                <div class="absolute top-2 right-2 bg-red-500 text-white text-xs px-2 py-1 rounded">
                                    Акция
                                </div>
                            @endif
                        </div>
                        
                        <!-- Информация о товаре -->
                        <div class="p-4">
                            <h3 class="font-semibold text-gray-900 mb-2 line-clamp-2">
                                <a href="{{ route('products.show', $product) }}" class="hover:text-blue-600">
                                    {{ $product->name }}
                                </a>
                            </h3>
                            
                            <p class="text-sm text-gray-600 mb-3 line-clamp-2">{{ $product->description }}</p>
                            
                            <!-- Рейтинг (заглушка) -->
                            <div class="flex items-center mb-3">
                                <div class="flex text-yellow-400">
                                    ★★★★★
                                </div>
                                <span class="text-sm text-gray-500 ml-2">({{ rand(10, 200) }})</span>
                            </div>
                            
                            <!-- Цена -->
                            <div class="mb-4">
                                <div class="price">{{ number_format($product->price, 0, '', ' ') }} ₽</div>
                                @if($product->price < 100000)
                                    <div class="old-price">{{ number_format($product->price * 1.1, 0, '', ' ') }} ₽</div>
                                @endif
                            </div>
                            
                            <!-- Кнопки -->
                            <div class="flex space-x-2">
                                @auth
                                    <form action="{{ route('cart.add', $product) }}" method="POST" class="flex-1">
                                        @csrf
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="w-full btn-dns-primary !py-2">
                                            В корзину
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('login') }}" class="flex-1 btn-dns-primary !py-2 text-center block">
                                        В корзину
                                    </a>
                                @endauth
                                
                                <a href="{{ route('products.show', $product) }}" 
                                   class="btn-dns-secondary !py-2 px-3 flex items-center justify-center">
                                    →
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <!-- Пагинация -->
            <div class="mt-8">
                {{ $products->links() }}
            </div>
        @endif
    </div>
</x-app-layout>