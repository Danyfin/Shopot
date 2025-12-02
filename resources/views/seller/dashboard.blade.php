<x-app-layout>
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-6">Панель продавца</h1>
        
        <div class="bg-white rounded-lg shadow-md p-6">
            <p class="text-lg mb-4">Добро пожаловать в панель продавца!</p>
            <p class="text-gray-600">Здесь вы можете управлять товарами и заказами.</p>
            
            <div class="mt-6">
                <a href="{{ route('products.index') }}" 
                   class="bg-blue-500 text-white px-6 py-3 rounded-lg hover:bg-blue-600">
                    Перейти к товарам
                </a>
            </div>
        </div>
    </div>
</x-app-layout>