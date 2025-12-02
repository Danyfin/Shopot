<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <!-- Главная -->
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Главная') }}
                    </x-nav-link>
                    
                    <!-- Каталог товаров -->
                    <x-nav-link :href="route('products.index')" :active="request()->routeIs('products.*')">
                        {{ __('Каталог') }}
                    </x-nav-link>
                    
                    <!-- Корзина (только для авторизованных) -->
                    @auth
                    <x-nav-link :href="route('cart.index')" :active="request()->routeIs('cart.*')">
                        {{ __('Корзина') }}
                        @php
                            $cartCount = \App\Models\CartItem::where('user_id', Auth::id())->count();
                        @endphp
                        @if($cartCount > 0)
                            <span class="ml-1 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-red-100 bg-red-600 rounded-full">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </x-nav-link>
                    
                    <!-- Мои заказы -->
                    <x-nav-link :href="route('orders.index')" :active="request()->routeIs('orders.*')">
                        {{ __('Мои заказы') }}
                    </x-nav-link>
                    @endauth
                    
                    <!-- Панель администратора (только для админов) -->
                    @auth
                    @if(Auth::user()->isAdmin())
                    <x-nav-link :href="route('admin.index')" :active="request()->routeIs('admin.*')">
                        {{ __('Панель администратора') }}
                    </x-nav-link>
                    @endif
                    @endauth
                    
                    <!-- Панель продавца (только для продавцов и админов) -->
                    @auth
                    @if(Auth::user()->isSeller() || Auth::user()->isAdmin())
                    <x-nav-link :href="route('seller.dashboard')" :active="request()->routeIs('seller.*')">
                        {{ __('Панель продавца') }}
                    </x-nav-link>
                    @endif
                    @endauth
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                @auth
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <div class="flex items-center">
                                <!-- Бейдж роли -->
                                @if(Auth::user()->isAdmin())
                                <span class="mr-2 inline-flex items-center rounded-full bg-red-100 px-2 py-1 text-xs font-medium text-red-700">
                                    Админ
                                </span>
                                @elseif(Auth::user()->isSeller())
                                <span class="mr-2 inline-flex items-center rounded-full bg-yellow-100 px-2 py-1 text-xs font-medium text-yellow-800">
                                    Продавец
                                </span>
                                @else
                                <span class="mr-2 inline-flex items-center rounded-full bg-blue-100 px-2 py-1 text-xs font-medium text-blue-700">
                                    Пользователь
                                </span>
                                @endif
                                
                                <div>{{ Auth::user()->name }}</div>
                            </div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <!-- Информация о пользователе -->
                        <div class="px-4 py-2 border-b border-gray-100">
                            <div class="font-medium text-gray-900">{{ Auth::user()->name }}</div>
                            <div class="text-sm text-gray-500">{{ Auth::user()->email }}</div>
                            <div class="text-xs text-gray-400 mt-1">
                                @if(Auth::user()->isAdmin())
                                    Роль: Администратор
                                @elseif(Auth::user()->isSeller())
                                    Роль: Продавец
                                @else
                                    Роль: Пользователь
                                @endif
                            </div>
                        </div>
                        
                        <x-dropdown-link :href="route('profile.edit')">
                            <i class="mr-2 fas fa-user"></i> {{ __('Профиль') }}
                        </x-dropdown-link>
                        
                        <x-dropdown-link :href="route('dashboard')">
                            <i class="mr-2 fas fa-tachometer-alt"></i> {{ __('Личный кабинет') }}
                        </x-dropdown-link>
                        
                        <!-- Разделитель -->
                        <div class="border-t border-gray-100"></div>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();"
                                    class="text-red-600 hover:text-red-800">
                                <i class="mr-2 fas fa-sign-out-alt"></i> {{ __('Выйти') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
                @else
                <!-- Кнопки входа/регистрации для гостей -->
                <div class="flex space-x-4">
                    <x-nav-link :href="route('login')">
                        {{ __('Войти') }}
                    </x-nav-link>
                    <x-nav-link :href="route('register')" class="bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600">
                        {{ __('Регистрация') }}
                    </x-nav-link>
                </div>
                @endauth
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <!-- Главная -->
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Главная') }}
            </x-responsive-nav-link>
            
            <!-- Каталог товаров -->
            <x-responsive-nav-link :href="route('products.index')" :active="request()->routeIs('products.*')">
                {{ __('Каталог') }}
            </x-responsive-nav-link>
            
            <!-- Корзина (только для авторизованных) -->
            @auth
            <x-responsive-nav-link :href="route('cart.index')" :active="request()->routeIs('cart.*')">
                {{ __('Корзина') }}
                @php
                    $cartCount = \App\Models\CartItem::where('user_id', Auth::id())->count();
                @endphp
                @if($cartCount > 0)
                    <span class="ml-2 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-red-100 bg-red-600 rounded-full">
                        {{ $cartCount }}
                    </span>
                @endif
            </x-responsive-nav-link>
            
            <!-- Мои заказы -->
            <x-responsive-nav-link :href="route('orders.index')" :active="request()->routeIs('orders.*')">
                {{ __('Мои заказы') }}
            </x-responsive-nav-link>
            
            <!-- Панель администратора (только для админов) -->
            @if(Auth::user()->isAdmin())
            <x-responsive-nav-link :href="route('admin.index')" :active="request()->routeIs('admin.*')">
                {{ __('Панель администратора') }}
            </x-responsive-nav-link>
            @endif
            
            <!-- Панель продавца (только для продавцов и админов) -->
            @if(Auth::user()->isSeller() || Auth::user()->isAdmin())
            <x-responsive-nav-link :href="route('seller.dashboard')" :active="request()->routeIs('seller.*')">
                {{ __('Панель продавца') }}
            </x-responsive-nav-link>
            @endif
            @endauth
        </div>

        <!-- Responsive Settings Options -->
        @auth
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
                <div class="text-xs text-gray-400 mt-1">
                    @if(Auth::user()->isAdmin())
                        Роль: Администратор
                    @elseif(Auth::user()->isSeller())
                        Роль: Продавец
                    @else
                        Роль: Пользователь
                    @endif
                </div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Профиль') }}
                </x-responsive-nav-link>
                
                <x-responsive-nav-link :href="route('dashboard')">
                    {{ __('Личный кабинет') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();"
                            class="text-red-600 hover:text-red-800">
                        {{ __('Выйти') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
        @else
        <!-- Кнопки входа/регистрации для гостей в мобильном меню -->
        <div class="pt-4 pb-3 border-t border-gray-200">
            <div class="px-4 space-y-2">
                <x-responsive-nav-link :href="route('login')" class="text-center bg-gray-100 rounded-md">
                    {{ __('Войти') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('register')" class="text-center bg-blue-500 text-white rounded-md hover:bg-blue-600">
                    {{ __('Регистрация') }}
                </x-responsive-nav-link>
            </div>
        </div>
        @endauth
    </div>
</nav>

<!-- Добавляем Font Awesome для иконок -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">