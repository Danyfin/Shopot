<x-app-layout>
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-6">Оформление заказа</h1>
        
        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif
        
        <form id="order-form" action="{{ route('orders.store') }}" method="POST">
            @csrf
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Данные покупателя -->
                <div>
                    <h2 class="text-xl font-semibold mb-4">Данные покупателя</h2>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium mb-2">ФИО *</label>
                            <input type="text" name="customer_name" 
                                   value="{{ Auth::user()->name }}"
                                   class="w-full px-4 py-2 border rounded-lg" required>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium mb-2">Адрес доставки *</label>
                            <textarea name="address" rows="3"
                                      class="w-full px-4 py-2 border rounded-lg" required></textarea>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium mb-2">Способ оплаты *</label>
                            <select name="payment_method" class="w-full px-4 py-2 border rounded-lg" required>
                                <option value="">Выберите способ оплаты</option>
                                <option value="МИР">МИР</option>
                                <option value="VISA">VISA</option>
                                <option value="MASTERCARD">MASTERCARD</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium mb-2">Способ доставки *</label>
                            <select name="delivery_method" id="delivery_method" 
                                    class="w-full px-4 py-2 border rounded-lg" required>
                                <option value="">Выберите способ доставки</option>
                                <option value="courier">Курьер (+300 руб.)</option>
                                <option value="pickup">Самовывоз (бесплатно)</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <!-- Итог заказа -->
                <div>
                    <h2 class="text-xl font-semibold mb-4">Ваш заказ</h2>
                    
                    <div class="bg-gray-50 rounded-lg p-6">
                        @foreach($cartItems as $item)
                        <div class="flex justify-between items-center mb-4 pb-4 border-b">
                            <div>
                                <p class="font-semibold">{{ $item->product->name }}</p>
                                <p class="text-sm text-gray-600">{{ $item->quantity }} × {{ $item->product->price }} руб.</p>
                            </div>
                            <span class="font-semibold">{{ $item->product->price * $item->quantity }} руб.</span>
                        </div>
                        @endforeach
                        
                        <div class="space-y-2 mt-4">
                            <div class="flex justify-between">
                                <span>Подытог:</span>
                                <span id="subtotal">{{ $subtotal }} руб.</span>
                            </div>
                            
                            <div class="flex justify-between">
                                <span>Доставка:</span>
                                <span id="delivery-cost">{{ $deliveryCost }} руб.</span>
                            </div>
                            
                            <!-- Промокод -->
                            <div class="mt-4">
                                <label class="block text-sm font-medium mb-2">Промокод</label>
                                <div class="flex">
                                    <input type="text" id="promo_code" name="promo_code" 
                                           class="flex-1 px-4 py-2 border rounded-l-lg" 
                                           placeholder="Введите промокод">
                                    <button type="button" id="apply-promo" 
                                            class="bg-blue-500 text-white px-4 py-2 rounded-r-lg">
                                        Применить
                                    </button>
                                </div>
                                <div id="promo-message" class="mt-2 text-sm"></div>
                            </div>
                            
                            <div class="flex justify-between">
                                <span>Скидка:</span>
                                <span id="discount-amount">0 руб.</span>
                            </div>
                            
                            <div class="border-t pt-4 font-semibold text-lg">
                                <div class="flex justify-between">
                                    <span>Итого:</span>
                                    <span id="total-amount">{{ $subtotal + $deliveryCost }} руб.</span>
                                </div>
                            </div>
                        </div>
                        
                        <button type="submit" 
                                class="w-full bg-green-500 text-white py-3 rounded-lg hover:bg-green-600 font-semibold mt-6">
                            Подтвердить заказ
                        </button>
                        
                        <a href="{{ route('cart.index') }}" 
                           class="block text-center text-blue-500 hover:text-blue-700 mt-4">
                            Вернуться в корзину
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const deliverySelect = document.getElementById('delivery_method');
            const subtotal = {{ $subtotal }};
            const deliveryCost = document.getElementById('delivery-cost');
            const totalAmount = document.getElementById('total-amount');
            const discountAmount = document.getElementById('discount-amount');
            const promoCodeInput = document.getElementById('promo_code');
            const applyPromoBtn = document.getElementById('apply-promo');
            const promoMessage = document.getElementById('promo-message');
            
            let currentDiscount = 0;
            
            // Обновление стоимости доставки
            deliverySelect.addEventListener('change', function() {
                const cost = this.value === 'courier' ? 300 : 0;
                deliveryCost.textContent = cost + ' руб.';
                updateTotal();
            });
            
            // Применение промокода
            applyPromoBtn.addEventListener('click', function() {
                const promoCode = promoCodeInput.value.trim();
                
                if (!promoCode) {
                    promoMessage.textContent = 'Введите промокод';
                    promoMessage.className = 'text-red-500';
                    return;
                }
                
                fetch('{{ route("orders.checkPromocode") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        promo_code: promoCode,
                        subtotal: subtotal
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        currentDiscount = data.discount;
                        discountAmount.textContent = data.discount + ' руб.';
                        promoMessage.textContent = data.message;
                        promoMessage.className = 'text-green-500';
                        updateTotal();
                    } else {
                        currentDiscount = 0;
                        discountAmount.textContent = '0 руб.';
                        promoMessage.textContent = data.message;
                        promoMessage.className = 'text-red-500';
                        updateTotal();
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    promoMessage.textContent = 'Ошибка при проверке промокода';
                    promoMessage.className = 'text-red-500';
                });
            });
            
            // Обновление итоговой суммы
            function updateTotal() {
                const deliveryCostValue = deliverySelect.value === 'courier' ? 300 : 0;
                const total = subtotal + deliveryCostValue - currentDiscount;
                totalAmount.textContent = total + ' руб.';
            }
            
            // Инициализация
            updateTotal();
        });
    </script>
</x-app-layout>