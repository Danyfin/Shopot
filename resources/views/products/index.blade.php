<x-app-layout>
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-6">Каталог товаров</h1>
        
        <!-- Поиск -->
        <form method="GET" action="{{ route('products.index') }}" class="mb-6">
            <div class="flex">
                <input type="text" name="search" placeholder="Поиск товаров..." 
                       value="{{ request('search') }}" 
                       class="w-full px-4 py-2 border rounded-l-lg focus:outline-none">
                <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded-r-lg">
                    Найти
                </button>
            </div>
        </form>
        
        <!-- Сетка товаров -->
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($products as $product)
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                  @if($product->image)
                      <img src="{{ $product->image }}" alt="{{ $product->name }}" 
                          class="w-full h-48 object-cover">
                  @else
                      <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                          <span class="text-gray-400">Нет фото</span>
                      </div>
                  @endif
                  <div class="p-4">
                      <h3 class="text-lg font-semibold mb-2">{{ $product->name }}</h3>
                      <p class="text-gray-600 text-sm mb-2">{{ $product->category->name ?? 'Без категории' }}</p>
                      <p class="text-gray-500 text-sm mb-4 line-clamp-2">{{ $product->description }}</p>
                      <div class="flex justify-between items-center">
                          <span class="text-xl font-bold text-green-600">{{ $product->price }} руб.</span>
                          <a href="{{ route('products.show', $product) }}" 
                            class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                              Подробнее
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
    </div>
</x-app-layout>