<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=roboto:400,500,700" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        :root {
            --dns-blue: #0066cc;
            --dns-blue-hover: #0052a3;
            --dns-orange: #ff6b00;
            --dns-gray: #f5f5f5;
            --dns-dark: #333333;
        }
        
        .dns-bg-blue {
            background-color: var(--dns-blue);
        }
        
        .dns-bg-gray {
            background-color: var(--dns-gray);
        }
        
        .dns-text-blue {
            color: var(--dns-blue);
        }
        
        .dns-border-blue {
            border-color: var(--dns-blue);
        }
        
        .btn-dns-primary {
            background-color: var(--dns-blue);
            color: white;
            padding: 12px 24px;
            border-radius: 4px;
            font-weight: 500;
            transition: background-color 0.2s;
        }
        
        .btn-dns-primary:hover {
            background-color: var(--dns-blue-hover);
        }
        
        .btn-dns-secondary {
            background-color: white;
            color: var(--dns-blue);
            border: 2px solid var(--dns-blue);
            padding: 10px 22px;
            border-radius: 4px;
            font-weight: 500;
            transition: all 0.2s;
        }
        
        .btn-dns-secondary:hover {
            background-color: var(--dns-blue);
            color: white;
        }
        
        .price {
            color: var(--dns-orange);
            font-weight: bold;
            font-size: 1.25rem;
        }
        
        .old-price {
            color: #999;
            text-decoration: line-through;
            font-size: 0.9rem;
        }
    </style>
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-50">
        <!-- Хедер как в DNS -->
        <header class="dns-bg-blue text-white shadow-sm">
            <div class="container mx-auto px-4">
                <div class="flex justify-between items-center py-4">
                    <!-- Логотип -->
                    <div class="flex items-center space-x-8">
                        <a href="{{ route('products.index') }}" class="text-2xl font-bold">
                            <span class="text-white">DNS</span>
                            <span class="text-orange-300">SHOP</span>
                        </a>
                        
                        <!-- Категории (если есть) -->
                        <nav class="hidden md:flex space-x-6">
                            <a href="{{ route('products.index') }}" class="hover:text-orange-300 transition">Каталог</a>
                            <a href="{{ route('cart.index') }}" class="hover:text-orange-300 transition">Корзина</a>
                            @auth
                                <a href="{{ route('orders.index') }}" class="hover:text-orange-300 transition">Заказы</a>
                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('admin.index') }}" class="hover:text-orange-300 transition">Админ</a>
                                @endif
                            @endauth
                        </nav>
                    </div>
                    
                    <!-- Правая часть хедера -->
                    <div class="flex items-center space-x-6">
                        <!-- Поиск -->
                        <form action="{{ route('products.index') }}" method="GET" class="hidden md:block">
                            <div class="relative">
                                <input type="text" name="search" placeholder="Поиск товаров..." 
                                       class="px-4 py-2 pr-10 rounded-lg text-gray-900 w-64 focus:outline-none">
                                <button type="submit" class="absolute right-3 top-2.5 text-gray-400">
                                    🔍
                                </button>
                            </div>
                        </form>
                        
                        <!-- Корзина -->
                        <a href="{{ route('cart.index') }}" class="relative hover:text-orange-300 transition">
                            🛒 Корзина
                            @auth
                                @php
                                    $cartCount = \App\Models\CartItem::where('user_id', auth()->id())->count();
                                @endphp
                                @if($cartCount > 0)
                                    <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                                        {{ $cartCount }}
                                    </span>
                                @endif
                            @endauth
                        </a>
                        
                        <!-- Профиль -->
                        @auth
                            <div class="relative group">
                                <button class="flex items-center space-x-2 hover:text-orange-300 transition">
                                    <span>{{ Auth::user()->name }}</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                                
                                <!-- Dropdown меню -->
                                <div class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-2 z-50 hidden group-hover:block">
                                    <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-gray-800 hover:bg-gray-100">Личный кабинет</a>
                                    <a href="{{ route('orders.index') }}" class="block px-4 py-2 text-gray-800 hover:bg-gray-100">Мои заказы</a>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="block w-full text-left px-4 py-2 text-gray-800 hover:bg-gray-100">
                                            Выйти
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @else
                            <div class="flex space-x-4">
                                <a href="{{ route('login') }}" class="btn-dns-secondary !py-2 !px-4">Войти</a>
                                <a href="{{ route('register') }}" class="btn-dns-primary !py-2 !px-4">Регистрация</a>
                            </div>
                        @endauth
                    </div>
                </div>
                
                <!-- Мобильное меню -->
                <div class="md:hidden py-2">
                    <div class="flex space-x-4 overflow-x-auto pb-2">
                        <a href="{{ route('products.index') }}" class="whitespace-nowrap">Каталог</a>
                        <a href="{{ route('cart.index') }}" class="whitespace-nowrap">Корзина</a>
                        @auth
                            <a href="{{ route('orders.index') }}" class="whitespace-nowrap">Заказы</a>
                        @endauth
                    </div>
                </div>
            </div>
        </header>

        <!-- Основной контент -->
        <main>
            @if (isset($header))
                <div class="container mx-auto px-4 py-6">
                    <h1 class="text-2xl font-bold text-gray-900">{{ $header }}</h1>
                </div>
            @endif

            <!-- Сообщения -->
            @if (session('success'))
                <div class="container mx-auto px-4 mt-4">
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                        {{ session('success') }}
                    </div>
                </div>
            @endif
            
            @if (session('error'))
                <div class="container mx-auto px-4 mt-4">
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                        {{ session('error') }}
                    </div>
                </div>
            @endif

            {{ $slot }}
        </main>

        <!-- Футер -->
        <footer class="bg-gray-800 text-white mt-12">
            <div class="container mx-auto px-4 py-8">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <div>
                        <h3 class="text-xl font-bold mb-4">DNS SHOP</h3>
                        <p class="text-gray-400">Интернет-магазин электроники</p>
                    </div>
                    
                    <div>
                        <h4 class="font-semibold mb-3">Покупателям</h4>
                        <ul class="space-y-2 text-gray-400">
                            <li><a href="{{ route('products.index') }}" class="hover:text-white">Каталог</a></li>
                            <li><a href="{{ route('cart.index') }}" class="hover:text-white">Корзина</a></li>
                            @auth
                                <li><a href="{{ route('orders.index') }}" class="hover:text-white">Заказы</a></li>
                            @endauth
                        </ul>
                    </div>
                    
                    <div>
                        <h4 class="font-semibold mb-3">Контакты</h4>
                        <ul class="space-y-2 text-gray-400">
                            <li>Телефон: 8-800-555-35-35</li>
                            <li>Email: info@dnsshop.ru</li>
                            <li>Адрес: г. Москва, ул. Примерная, 1</li>
                        </ul>
                    </div>
                    
                    <div>
                        <h4 class="font-semibold mb-3">Мы в соцсетях</h4>
                        <div class="flex space-x-4">
                            <a href="#" class="text-gray-400 hover:text-white">VK</a>
                            <a href="#" class="text-gray-400 hover:text-white">Telegram</a>
                            <a href="#" class="text-gray-400 hover:text-white">YouTube</a>
                        </div>
                    </div>
                </div>
                
                <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
                    <p>&copy; {{ date('Y') }} DNS SHOP. Все права защищены.</p>
                </div>
            </div>
        </footer>
    </div>
    
    <script>
        // Простой скрипт для dropdown
        document.addEventListener('DOMContentLoaded', function() {
            // Открытие/закрытие dropdown при клике
            document.addEventListener('click', function(e) {
                if (e.target.closest('.group')) {
                    return;
                }
                document.querySelectorAll('.group-hover\\:block').forEach(el => {
                    el.classList.add('hidden');
                });
            });
            
            // Мобильное меню
            const mobileMenuBtn = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');
            
            if (mobileMenuBtn) {
                mobileMenuBtn.addEventListener('click', function() {
                    mobileMenu.classList.toggle('hidden');
                });
            }
        });
    </script>
</body>
</html>