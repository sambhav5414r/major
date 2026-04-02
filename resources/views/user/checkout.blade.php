<x-guest-layout>
    <!-- Page Header -->
    <section class="bg-gradient-to-br from-primary via-primary-dark to-primary text-white py-10 relative overflow-hidden">
        <div class="container mx-auto px-4">
            <h1 class="text-3xl md:text-4xl font-bold mb-2">Checkout</h1>
            <p class="text-gray-200">Complete your order</p>
        </div>
    </section>

    <section class="py-12 bg-gray-50">
        <div class="container mx-auto px-4">
            <form id="checkoutForm" onsubmit="return processOrder(event)">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Left Column - Details -->
                    <div class="lg:col-span-2 space-y-6">
                        <!-- Contact Information -->
                        <div class="bg-white rounded-2xl shadow-lg p-6">
                            <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                                <i class="fas fa-user-circle text-[#F67325] mr-3"></i> Contact Information
                            </h2>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Full Name <span class="text-red-500">*</span></label>
                                    <input type="text" name="name" id="inputName" required
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#F67325] focus:border-transparent"
                                           placeholder="Enter your full name">
                                    <small class="text-red-500 error-msg hidden" id="errorName">Please enter your name</small>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Email <span class="text-red-500">*</span></label>
                                    <input type="email" name="email" id="inputEmail" required
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#F67325] focus:border-transparent"
                                           placeholder="your@email.com">
                                    <small class="text-red-500 error-msg hidden" id="errorEmail">Enter valid email</small>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number <span class="text-red-500">*</span></label>
                                    <input type="tel" name="contact" id="inputContact" required
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#F67325] focus:border-transparent"
                                           placeholder="10-digit mobile number">
                                    <small class="text-red-500 error-msg hidden" id="errorContact">Enter valid phone</small>
                                </div>
                            </div>
                        </div>

                        <!-- Shipping Address -->
                        <div class="bg-white rounded-2xl shadow-lg p-6">
                            <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                                <i class="fas fa-map-marker-alt text-[#F67325] mr-3"></i> Shipping Address
                            </h2>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Full Address <span class="text-red-500">*</span></label>
                                <textarea name="address" id="inputAddress" rows="3" required
                                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#F67325] focus:border-transparent"
                                          placeholder="House No., Street, City, State, PIN"></textarea>
                                <small class="text-red-500 error-msg hidden" id="errorAddress">Enter complete address</small>
                            </div>
                        </div>

                        <!-- Order Items -->
                        <div class="bg-white rounded-2xl shadow-lg p-6">
                            <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                                <i class="fas fa-shopping-bag text-[#F67325] mr-3"></i> Order Items
                            </h2>
                            @if(isset($product))
                            @php
                                $productImage = asset('assets/images/Product (1).jpg');

                                if (!empty($product->image)) {
                                    $productImage = str_starts_with($product->image, 'products/') && Storage::disk('public')->exists($product->image)
                                        ? Storage::url($product->image)
                                        : asset('assets/images/' . basename($product->image));
                                }
                            @endphp
                            <div class="flex items-center gap-4 border-b pb-4">
                                <img src="{{ $productImage }}" alt="{{ $product->title }}" class="w-20 h-20 object-cover rounded-lg">
                                <div class="flex-1">
                                    <h3 class="font-semibold text-gray-800">{{ $product->title }}</h3>
                                    <p class="text-gray-500 text-sm">Qty: 1</p>
                                </div>
                                <span class="font-bold text-[#F67325]">₹{{ number_format($product->price, 2) }}</span>
                            </div>
                            @elseif(isset($cartItems) && count($cartItems) > 0)
                            @foreach($cartItems as $item)
                            @php
                                $cartProductImage = asset('assets/images/Product (1).jpg');

                                if (!empty($item->product?->image)) {
                                    $cartProductImage = str_starts_with($item->product->image, 'products/') && Storage::disk('public')->exists($item->product->image)
                                        ? Storage::url($item->product->image)
                                        : asset('assets/images/' . basename($item->product->image));
                                }
                            @endphp
                            <div class="flex items-center gap-4 border-b pb-4 mb-4">
                                <img src="{{ $cartProductImage }}" alt="{{ $item->product->title ?? 'Product' }}" class="w-20 h-20 object-cover rounded-lg">
                                <div class="flex-1">
                                    <h3 class="font-semibold text-gray-800">{{ $item->product->title ?? 'Product' }}</h3>
                                    <p class="text-gray-500 text-sm">Qty: {{ $item->quantity }}</p>
                                </div>
                                <span class="font-bold text-[#F67325]">₹{{ number_format(($item->product->price ?? 0) * $item->quantity, 2) }}</span>
                            </div>
                            @endforeach
                            @endif
                        </div>

                        <!-- Payment Method -->
                        <div class="bg-white rounded-2xl shadow-lg p-6">
                            <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                                <i class="fas fa-credit-card text-[#F67325] mr-3"></i> Payment Method
                            </h2>
                            
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-6">
                                <label class="payment-method-card cursor-pointer selected">
                                    <input type="radio" name="payment_method" value="upi" class="hidden" checked>
                                    <div class="border-2 border-gray-200 rounded-xl p-4 text-center transition-all hover:border-[#F67325]">
                                        <i class="fas fa-mobile-alt text-2xl text-gray-600 mb-2"></i>
                                        <span class="block text-sm font-medium">UPI</span>
                                    </div>
                                </label>
                                <label class="payment-method-card cursor-pointer">
                                    <input type="radio" name="payment_method" value="card" class="hidden">
                                    <div class="border-2 border-gray-200 rounded-xl p-4 text-center transition-all hover:border-[#F67325]">
                                        <i class="fas fa-credit-card text-2xl text-gray-600 mb-2"></i>
                                        <span class="block text-sm font-medium">Card</span>
                                    </div>
                                </label>
                                <label class="payment-method-card cursor-pointer">
                                    <input type="radio" name="payment_method" value="netbanking" class="hidden">
                                    <div class="border-2 border-gray-200 rounded-xl p-4 text-center transition-all hover:border-[#F67325]">
                                        <i class="fas fa-university text-2xl text-gray-600 mb-2"></i>
                                        <span class="block text-sm font-medium">Net Banking</span>
                                    </div>
                                </label>
                            </div>

                            <!-- UPI Details -->
                            <div id="upiDetails" class="mb-4 p-4 bg-purple-50 rounded-xl border border-purple-200">
                                <label class="block text-sm font-medium text-gray-700 mb-1">UPI ID <span class="text-red-500">*</span></label>
                                <input type="text" name="upi_id" id="inputUpiId" placeholder="yourname@upi"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#F67325] focus:border-transparent">
                                <small class="text-red-500 error-msg hidden" id="errorUpiId">Enter valid UPI ID</small>
                            </div>

                            <!-- Card Details -->
                            <div id="cardDetails" class="mb-4 p-4 bg-blue-50 rounded-xl border border-blue-200 hidden">
                                <div class="mb-3">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Card Number <span class="text-red-500">*</span></label>
                                    <input type="text" name="card_number" id="inputCardNumber" placeholder="1234 5678 9012 3456" maxlength="19"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#F67325] focus:border-transparent">
                                    <small class="text-red-500 error-msg hidden" id="errorCardNumber">Enter valid card number</small>
                                </div>
                                <div class="grid grid-cols-2 gap-3 mb-3">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Expiry <span class="text-red-500">*</span></label>
                                        <input type="text" name="card_expiry" id="inputCardExpiry" placeholder="MM/YY" maxlength="5"
                                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#F67325] focus:border-transparent">
                                        <small class="text-red-500 error-msg hidden" id="errorCardExpiry">Enter valid expiry date</small>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">CVV <span class="text-red-500">*</span></label>
                                        <input type="text" name="card_cvv" id="inputCardCvv" placeholder="123" maxlength="4"
                                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#F67325] focus:border-transparent">
                                        <small class="text-red-500 error-msg hidden" id="errorCardCvv">Enter valid CVV</small>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Name on Card <span class="text-red-500">*</span></label>
                                    <input type="text" name="card_name" id="inputCardName" placeholder="Name as on card"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#F67325] focus:border-transparent">
                                    <small class="text-red-500 error-msg hidden" id="errorCardName"></small>
                                </div>
                            </div>

                            <!-- Net Banking Details -->
                            <div id="netbankingDetails" class="mb-4 p-4 bg-green-50 rounded-xl border border-green-200 hidden">
                                <h5 class="font-bold text-green-800 mb-3 flex items-center">
                                    <i class="fas fa-university mr-2"></i> Select Bank
                                </h5>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Select Bank <span class="text-red-500">*</span></label>
                                    <select name="bank_name" id="inputBankName" onchange="showBankForm()"
                                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#F67325] focus:border-transparent">
                                        <option value="">-- Select Bank --</option>
                                        <option value="sbi">State Bank of India</option>
                                        <option value="hdfc">HDFC Bank</option>
                                        <option value="icici">ICICI Bank</option>
                                        <option value="axis">Axis Bank</option>
                                        <option value="pnb">Punjab National Bank</option>
                                        <option value="bob">Bank of Baroda</option>
                                        <option value="yes">Yes Bank</option>
                                        <option value="kotak">Kotak Bank</option>
                                        <option value="idbi">IDBI Bank</option>
                                        <option value="other">Other Banks</option>
                                    </select>
                                    <small class="text-red-500 error-msg hidden" id="errorBankName"></small>
                                </div>
                                
                                <!-- Bank Form -->
                                <div id="bankFormDetails" class="mt-4 hidden">
                                    <div class="bg-white p-4 rounded-xl border border-green-200">
                                        <h6 class="font-bold text-green-800 mb-3"><i class="fas fa-lock mr-2"></i>Bank Details</h6>
                                        <div class="mb-3">
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Account Number <span class="text-red-500">*</span></label>
                                            <input type="text" name="account_number" id="inputAccountNumber" placeholder="Enter account number"
                                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#F67325] focus:border-transparent">
                                            <small class="text-red-500 error-msg hidden" id="errorAccountNumber"></small>
                                        </div>
                                        <div class="mb-3">
                                            <label class="block text-sm font-medium text-gray-700 mb-1">IFSC Code <span class="text-red-500">*</span></label>
                                            <input type="text" name="ifsc_code" id="inputIfscCode" placeholder="SBIN0001234" maxlength="11"
                                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#F67325] focus:border-transparent">
                                            <small class="text-red-500 error-msg hidden" id="errorIfscCode"></small>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Holder Name <span class="text-red-500">*</span></label>
                                            <input type="text" name="account_holder_name" id="inputAccountHolderName" placeholder="Name as per bank"
                                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#F67325] focus:border-transparent">
                                            <small class="text-red-500 error-msg hidden" id="errorAccountHolderName"></small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Terms -->
                            <div class="mt-4">
                                <label class="flex items-start cursor-pointer">
                                    <input type="checkbox" name="terms" id="termsCheckbox" required
                                           class="w-5 h-5 mt-0.5 text-[#F67325] border-gray-300 rounded focus:ring-[#F67325]">
                                    <span class="ml-3 text-sm text-gray-600">
                                        I agree to the <a href="{{ route('terms') }}" class="text-[#F67325] hover:underline">Terms & Conditions</a>
                                    </span>
                                </label>
                            </div>

                            <!-- Error Display -->
                            <div id="paymentErrors" class="mt-4 bg-red-50 border border-red-200 rounded-lg p-4 hidden">
                                <ul class="list-disc list-inside text-sm text-red-600" id="errorList"></ul>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column - Order Summary -->
                    <div class="lg:col-span-1">
                        <div class="bg-white rounded-2xl shadow-lg p-6 sticky top-4">
                            <h2 class="text-xl font-bold text-gray-800 mb-4">Order Summary</h2>
                            
                            <div class="space-y-3 mb-4">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Subtotal</span>
                                    <span class="font-semibold">₹{{ number_format($total ?? ($product->price ?? 0), 2) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Shipping</span>
                                    <span class="font-semibold text-green-600">Free</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">GST (18%)</span>
                                    <span class="font-semibold">₹{{ number_format(($total ?? ($product->price ?? 0)) * 0.18, 2) }}</span>
                                </div>
                            </div>
                            
                            <div class="border-t pt-4 mb-4">
                                <div class="flex justify-between items-center">
                                    <span class="text-lg font-bold text-gray-800">Total</span>
                                    <span class="text-2xl font-bold text-[#F67325]">₹{{ number_format(($total ?? ($product->price ?? 0)) * 1.18, 2) }}</span>
                                </div>
                            </div>

                            <!-- Hidden product_id -->
                            @if(isset($product))
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="checkout_type" value="product">
                            @else
                            <input type="hidden" name="checkout_type" value="cart">
                            @endif

                            <button type="submit" id="payButton"
                                    class="w-full bg-gradient-to-r from-[#F67325] to-[#D65F14] hover:from-[#D65F14] hover:to-[#F67325] text-white py-4 rounded-xl font-bold text-lg transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 flex items-center justify-center gap-3">
                                <i class="fas fa-lock"></i>
                                <span id="payButtonText">Place Order & Pay ₹{{ number_format(($total ?? ($product->price ?? 0)) * 1.18, 2) }}</span>
                            </button>
                            <p class="text-xs text-gray-500 text-center mt-3">By continuing, you agree to the Terms & Conditions.</p>

                            <div class="flex items-center justify-center gap-2 mt-4 text-gray-500 text-sm">
                                <i class="fas fa-shield-alt text-green-500"></i>
                                <span>100% Secure Payment</span>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <style>
        .payment-method-card.selected .border-2 {
            border-color: #F67325 !important;
            background-color: #FFF7ED;
        }
    </style>

    <script>
        // Payment method change
        document.querySelectorAll('.payment-method-card input').forEach(input => {
            input.addEventListener('change', function() {
                document.querySelectorAll('.payment-method-card').forEach(card => {
                    card.classList.remove('selected');
                });
                this.closest('.payment-method-card').classList.add('selected');
                
                document.getElementById('upiDetails').classList.add('hidden');
                document.getElementById('cardDetails').classList.add('hidden');
                document.getElementById('netbankingDetails').classList.add('hidden');
                if (this.value === 'upi') document.getElementById('upiDetails').classList.remove('hidden');
                if (this.value === 'card') document.getElementById('cardDetails').classList.remove('hidden');
                if (this.value === 'netbanking') document.getElementById('netbankingDetails').classList.remove('hidden');
            });
        });

        // Show bank form
        function showBankForm() {
            const bankName = document.getElementById('inputBankName').value;
            const bankForm = document.getElementById('bankFormDetails');
            if (bankName) {
                bankForm.classList.remove('hidden');
            } else {
                bankForm.classList.add('hidden');
            }
        }

        // Card number formatting
        document.getElementById('inputCardNumber')?.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\s/g, '').replace(/\D/g, '');
            let formatted = value.match(/.{1,4}/g)?.join(' ') || '';
            e.target.value = formatted;
        });

        // Expiry formatting
        document.getElementById('inputCardExpiry')?.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length >= 2) {
                value = value.substring(0,2) + '/' + value.substring(2);
            }
            e.target.value = value;
        });

        // Form validation
        function validateForm() {
            let isValid = true;
            let errors = [];

            document.querySelectorAll('.error-msg').forEach(el => el.classList.add('hidden'));
            document.querySelectorAll('.border-red-500').forEach(el => el.classList.remove('border-red-500'));
            document.getElementById('paymentErrors').classList.add('hidden');

            const name = document.getElementById('inputName');
            const email = document.getElementById('inputEmail');
            const contact = document.getElementById('inputContact');
            const address = document.getElementById('inputAddress');
            const terms = document.getElementById('termsCheckbox');

            if (!name.value.trim() || name.value.trim().length < 2) {
                document.getElementById('errorName').classList.remove('hidden');
                name.classList.add('border-red-500');
                errors.push('Please enter your full name');
                isValid = false;
            }

            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email.value)) {
                document.getElementById('errorEmail').classList.remove('hidden');
                email.classList.add('border-red-500');
                errors.push('Please enter a valid email');
                isValid = false;
            }

            if (contact.value.replace(/[\s-]/g, '').length < 10) {
                document.getElementById('errorContact').classList.remove('hidden');
                contact.classList.add('border-red-500');
                errors.push('Please enter a valid phone number');
                isValid = false;
            }

            if (!address.value.trim() || address.value.trim().length < 10) {
                document.getElementById('errorAddress').classList.remove('hidden');
                address.classList.add('border-red-500');
                errors.push('Please enter complete address');
                isValid = false;
            }

            const paymentMethod = document.querySelector('input[name="payment_method"]:checked')?.value;
            
            if (paymentMethod === 'upi') {
                const upiId = document.getElementById('inputUpiId');
                if (!upiId.value.trim() || !upiId.value.includes('@')) {
                    document.getElementById('errorUpiId').classList.remove('hidden');
                    upiId.classList.add('border-red-500');
                    errors.push('Please enter valid UPI ID');
                    isValid = false;
                }
            }
            
            if (paymentMethod === 'card') {
                const cardNumber = document.getElementById('inputCardNumber');
                const cardExpiry = document.getElementById('inputCardExpiry');
                const cardCvv = document.getElementById('inputCardCvv');
                const cardName = document.getElementById('inputCardName');
                const cleanedCardNumber = cardNumber.value.replace(/\s/g, '');
                const expiryValue = cardExpiry.value.trim();
                const expiryMatch = expiryValue.match(/^(0[1-9]|1[0-2])\/(\d{2})$/);
                const cvvValue = cardCvv.value.trim();

                if (cleanedCardNumber.length !== 16) {
                    document.getElementById('errorCardNumber').classList.remove('hidden');
                    cardNumber.classList.add('border-red-500');
                    errors.push('Card number must be exactly 16 digits');
                    isValid = false;
                }

                if (!expiryMatch) {
                    document.getElementById('errorCardExpiry').classList.remove('hidden');
                    cardExpiry.classList.add('border-red-500');
                    errors.push('Please enter a valid expiry date in MM/YY format');
                    isValid = false;
                } else {
                    const expiryMonth = Number(expiryMatch[1]);
                    const expiryYear = 2000 + Number(expiryMatch[2]);
                    const today = new Date();
                    const currentMonth = today.getMonth() + 1;
                    const currentYear = today.getFullYear();

                    if (expiryYear < currentYear || (expiryYear === currentYear && expiryMonth < currentMonth)) {
                        document.getElementById('errorCardExpiry').classList.remove('hidden');
                        cardExpiry.classList.add('border-red-500');
                        errors.push('Card expiry date cannot be in the past');
                        isValid = false;
                    }
                }

                if (!/^\d{3,4}$/.test(cvvValue)) {
                    document.getElementById('errorCardCvv').classList.remove('hidden');
                    cardCvv.classList.add('border-red-500');
                    errors.push('CVV must be 3 or 4 digits');
                    isValid = false;
                }

                if (!cardName.value.trim() || cardName.value.trim().length < 2) {
                    document.getElementById('errorCardName').classList.remove('hidden');
                    cardName.classList.add('border-red-500');
                    errors.push('Please enter the name on card');
                    isValid = false;
                }
            }
            
            if (paymentMethod === 'netbanking') {
                const bankName = document.getElementById('inputBankName');
                if (!bankName.value.trim()) {
                    document.getElementById('errorBankName').classList.remove('hidden');
                    errors.push('Please select a bank');
                    isValid = false;
                } else {
                    const accountNumber = document.getElementById('inputAccountNumber');
                    const ifscCode = document.getElementById('inputIfscCode');
                    const accountHolderName = document.getElementById('inputAccountHolderName');
                    
                    if (!accountNumber.value.trim() || accountNumber.value.length < 9) {
                        document.getElementById('errorAccountNumber').classList.remove('hidden');
                        accountNumber.classList.add('border-red-500');
                        errors.push('Enter valid account number');
                        isValid = false;
                    }
                    
                    const ifscRegex = /^[A-Z]{4}0[A-Z0-9]{6}$/;
                    if (!ifscRegex.test(ifscCode.value.trim())) {
                        document.getElementById('errorIfscCode').classList.remove('hidden');
                        ifscCode.classList.add('border-red-500');
                        errors.push('Enter valid IFSC code');
                        isValid = false;
                    }
                    
                    if (!accountHolderName.value.trim()) {
                        document.getElementById('errorAccountHolderName').classList.remove('hidden');
                        accountHolderName.classList.add('border-red-500');
                        errors.push('Enter account holder name');
                        isValid = false;
                    }
                }
            }

            if (!terms.checked) {
                errors.push('Please accept Terms & Conditions');
                isValid = false;
            }

            if (errors.length > 0) {
                const errorList = document.getElementById('errorList');
                errorList.innerHTML = errors.map(e => `<li>${e}</li>`).join('');
                document.getElementById('paymentErrors').classList.remove('hidden');
            }

            return isValid;
        }

        function getPaymentMethodLabel(method) {
            if (method === 'upi') return 'UPI';
            if (method === 'card') return 'Card';
            if (method === 'netbanking') return 'Net Banking';
            return 'Payment';
        }

        function maskCardNumber(number) {
            const cleaned = (number || '').replace(/\s/g, '');
            if (cleaned.length < 4) return cleaned;
            return '**** **** **** ' + cleaned.slice(-4);
        }

        async function showPaymentReview(formData) {
            const method = formData.get('payment_method');
            const amount = '₹{{ number_format(($total ?? ($product->price ?? 0)) * 1.18, 2) }}';
            let methodDetails = getPaymentMethodLabel(method);

            if (method === 'upi') {
                methodDetails = `UPI ID: ${formData.get('upi_id')}`;
            } else if (method === 'card') {
                methodDetails = `Card: ${maskCardNumber(formData.get('card_number'))}`;
            } else if (method === 'netbanking') {
                methodDetails = `Bank: ${formData.get('bank_name') || 'Selected Bank'}`;
            }

            const result = await Swal.fire({
                title: 'Review Payment',
                html: `
                    <div class="text-left space-y-3">
                        <div><strong>Amount:</strong> ${amount}</div>
                        <div><strong>Name:</strong> ${formData.get('name')}</div>
                        <div><strong>Method:</strong> ${getPaymentMethodLabel(method)}</div>
                        <div><strong>Details:</strong> ${methodDetails}</div>
                    </div>
                `,
                icon: 'info',
                showCancelButton: true,
                confirmButtonColor: '#F67325',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Continue Payment',
                cancelButtonText: 'Cancel'
            });

            return result.isConfirmed;
        }

        async function simulatePaymentGateway(formData) {
            const method = formData.get('payment_method');

            await Swal.fire({
                title: 'Connecting to secure gateway...',
                html: 'Preparing your payment session',
                allowOutsideClick: false,
                allowEscapeKey: false,
                timer: 1200,
                didOpen: () => Swal.showLoading()
            });

            if (method === 'upi') {
                const result = await Swal.fire({
                    title: 'Approve UPI Request',
                    html: `A collect request has been sent to <strong>${formData.get('upi_id')}</strong>.<br>Please approve it in your UPI app to continue.`,
                    icon: 'info',
                    showCancelButton: true,
                    confirmButtonColor: '#F67325',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'I Approved It',
                    cancelButtonText: 'Cancel Payment'
                });

                return result.isConfirmed;
            }

            if (method === 'card') {
                const otpResult = await Swal.fire({
                    title: 'OTP Verification',
                    input: 'text',
                    inputLabel: 'Enter the 6-digit OTP sent to your registered mobile number',
                    inputPlaceholder: '123456',
                    inputAttributes: {
                        maxlength: 6,
                        inputmode: 'numeric',
                        autocapitalize: 'off',
                        autocorrect: 'off'
                    },
                    showCancelButton: true,
                    confirmButtonColor: '#F67325',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Verify OTP',
                    preConfirm: (value) => {
                        if (!/^\d{6}$/.test((value || '').trim())) {
                            Swal.showValidationMessage('OTP must be exactly 6 digits');
                            return false;
                        }

                        return value;
                    }
                });

                return otpResult.isConfirmed;
            }

            if (method === 'netbanking') {
                const result = await Swal.fire({
                    title: 'Bank Authorization',
                    html: `You are being redirected to <strong>${formData.get('bank_name') || 'your bank'}</strong> for secure authorization.<br>Continue after completing the bank login and payment approval.`,
                    icon: 'info',
                    showCancelButton: true,
                    confirmButtonColor: '#F67325',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Authorize Payment',
                    cancelButtonText: 'Cancel Payment'
                });

                return result.isConfirmed;
            }

            return true;
        }

        // Process Order
        async function processOrder(e) {
            e.preventDefault();
            
            if (!validateForm()) {
                return false;
            }

            const btn = document.getElementById('payButton');
            const btnText = document.getElementById('payButtonText');
            const form = document.getElementById('checkoutForm');
            const formData = new FormData(form);

            const approvedReview = await showPaymentReview(formData);
            if (!approvedReview) {
                return false;
            }

            const approvedGateway = await simulatePaymentGateway(formData);
            if (!approvedGateway) {
                Swal.fire({
                    icon: 'info',
                    title: 'Payment Cancelled',
                    text: 'Your order was not placed because the payment was cancelled.',
                    confirmButtonColor: '#F67325'
                });
                return false;
            }

            btn.disabled = true;
            btnText.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Verifying Payment...';

            try {
                const response = await fetch("{{ route('payment.verify') }}", {
                    method: 'POST',
                    headers: { 
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': "{{ csrf_token() }}" 
                    },
                    body: JSON.stringify(Object.fromEntries(formData))
                });

                const result = await response.json();
                
                if (result.success) {
                    btn.disabled = false;
                    btnText.innerHTML = 'Place Order & Pay ₹{{ number_format(($total ?? ($product->price ?? 0)) * 1.18, 2) }}';
                    Swal.fire({
                        icon: 'success',
                        title: 'Order Placed!',
                        text: 'Order ID: ' + result.order_id,
                        confirmButtonColor: '#F67325',
                        confirmButtonText: 'View Order'
                    }).then(() => {
                        window.location.href = "{{ route('payment.success') }}";
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: result.message || 'Failed to place order',
                        confirmButtonColor: '#F67325'
                    });
                    btn.disabled = false;
                    btnText.innerHTML = 'Place Order & Pay';
                }
                
            } catch (err) {
                console.error(err);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Something went wrong',
                    confirmButtonColor: '#F67325'
                });
                btn.disabled = false;
                btnText.innerHTML = 'Place Order & Pay';
            }
            
            return false;
        }
    </script>
</x-guest-layout>
