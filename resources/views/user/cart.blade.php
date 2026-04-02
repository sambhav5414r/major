<x-guest-layout>
    <!-- Page Header -->
    <section class="bg-gradient-to-br from-primary via-primary-dark to-primary text-white py-12 md:py-20 relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute inset-0" style="background-image: url('{{ asset('assets/images/about-hero.png') }}'); background-size: cover; background-position: center;"></div>
        </div>
        <div class="container mx-auto px-4 relative z-10 text-center">
            <span class="inline-block bg-secondary/20 text-secondary px-4 py-2 rounded-full text-sm font-semibold mb-3">Shopping Experience</span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold mb-4">Your Shopping Cart</h1>
            <p class="text-lg md:text-xl text-gray-200 font-light max-w-2xl mx-auto">Review your selected premium food machinery solutions</p>
        </div>
    </section>

    <!-- Cart Section -->
    <section class="section-padding bg-gray-50 min-h-[600px]">
        <div class="container mx-auto px-4">
            @if(session('success'))
                <div class="mb-8 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded-r-xl shadow-sm animate-fade-in">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle mr-3 text-xl"></i>
                        <span class="font-medium">{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            @if($cartItems->isEmpty())
                <div class="bg-white rounded-3xl p-12 text-center shadow-sm border border-gray-100 max-w-2xl mx-auto">
                    <div class="w-24 h-24 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-shopping-basket text-4xl text-gray-300"></i>
                    </div>
                    <h2 class="text-3xl font-bold text-primary mb-4">Your cart is empty</h2>
                    <p class="text-gray-500 mb-8 text-lg">Looks like you haven't added any premium machinery to your cart yet.</p>
                    <a href="{{ route('products') }}" class="inline-flex items-center bg-secondary hover:bg-secondary-dark text-white px-8 py-4 rounded-xl font-bold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                        <i class="fas fa-arrow-left mr-2"></i> Continue Shopping
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Cart Items -->
                    <div class="lg:col-span-2 space-y-6">
                        @foreach($cartItems as $item)
                            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex flex-col md:flex-row items-center gap-6 transition-all hover:shadow-md">
                                <!-- Image -->
                                <div class="w-32 h-32 md:w-40 md:h-40 bg-gray-50 rounded-xl p-4 flex items-center justify-center flex-shrink-0">
                                    <img src="{{ str_starts_with($item->product->image, 'products/') ? Storage::url($item->product->image) : asset('assets/images/' . $item->product->image) }}" 
                                         alt="{{ $item->product->title }}" 
                                         class="w-full h-full object-contain">
                                </div>

                                <!-- Details -->
                                <div class="flex-grow text-center md:text-left">
                                    <h3 class="text-xl font-bold text-primary mb-2">{{ $item->product->title }}</h3>
                                    <p class="text-gray-500 text-sm mb-4 line-clamp-2">{{ Str::limit($item->product->description, 100) }}</p>
                                    <div class="text-2xl font-black text-secondary">₹{{ number_format($item->product->price, 2) }}</div>
                                </div>

                                <!-- Quantity & Actions -->
                                <div class="flex flex-col items-center md:items-end gap-6 w-full md:w-auto">
                                    <div class="flex items-center bg-gray-50 rounded-xl border border-gray-100 p-1">
                                        <form action="{{ route('cart.update', $item->id) }}" method="POST" class="flex items-center">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" name="quantity" value="{{ $item->quantity - 1 }}" 
                                                    class="w-10 h-10 flex items-center justify-center rounded-lg hover:bg-white hover:shadow-sm text-gray-500 transition-all"
                                                    {{ $item->quantity <= 1 ? 'disabled' : '' }}>
                                                <i class="fas fa-minus text-xs"></i>
                                            </button>
                                            <span class="w-12 text-center font-bold text-primary">{{ $item->quantity }}</span>
                                            <button type="submit" name="quantity" value="{{ $item->quantity + 1 }}" 
                                                    class="w-10 h-10 flex items-center justify-center rounded-lg hover:bg-white hover:shadow-sm text-gray-500 transition-all">
                                                <i class="fas fa-plus text-xs"></i>
                                            </button>
                                        </form>
                                    </div>
                                    
                                    <form action="{{ route('cart.destroy', $item->id) }}" method="POST" class="remove-cart-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-400 hover:text-red-600 font-medium flex items-center gap-2 transition-colors group remove-cart-btn" data-title="Remove Product?" data-text="Are you sure you want to remove this product from your cart?">
                                            <i class="fas fa-trash-alt group-hover:shake"></i>
                                            <span>Remove</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Summary -->
                    <div class="lg:col-span-1">
                        <div class="bg-white rounded-3xl p-8 shadow-lg border border-gray-100 sticky top-24">
                            <h3 class="text-2xl font-bold text-primary mb-8 border-b pb-4">Order Summary</h3>
                            
                            <div class="space-y-4 mb-8">
                                <div class="flex justify-between text-gray-600">
                                    <span>Subtotal</span>
                                    <span class="font-bold text-primary">₹{{ number_format($total, 2) }}</span>
                                </div>
                                <div class="flex justify-between text-gray-600">
                                    <span>Shipping</span>
                                    <span class="text-green-500 font-bold">Free</span>
                                </div>
                                <div class="flex justify-between text-gray-600">
                                    <span>Tax (GST)</span>
                                    <span class="font-bold text-primary">Included</span>
                                </div>
                                <div class="pt-4 border-t flex justify-between items-center">
                                    <span class="text-xl font-bold text-primary">Total</span>
                                    <span class="text-3xl font-black text-secondary">₹{{ number_format($total, 2) }}</span>
                                </div>
                            </div>

                            <button onclick="openPaymentModal()" class="w-full bg-primary hover:bg-primary-dark text-white py-5 rounded-2xl font-bold text-lg shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 flex items-center justify-center gap-3">
                                <i class="fas fa-lock"></i>
                                <span>Proceed to Checkout</span>
                            </button>
                            
                            <div class="mt-8 flex items-center justify-center gap-4 text-gray-400">
                                <i class="fab fa-cc-visa text-3xl"></i>
                                <i class="fab fa-cc-mastercard text-3xl"></i>
                                <i class="fab fa-cc-amazon-pay text-3xl"></i>
                                <i class="fas fa-university text-2xl"></i>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <!-- Payment Modal (Mirrored from product-detail) -->
    @if(!$cartItems->isEmpty())
    <div id="paymentModal" class="fixed inset-0 bg-black/60 z-[9999] hidden items-center justify-center overflow-y-auto py-4 px-2">
        <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full mx-auto my-4 md:my-8 max-h-[95vh] overflow-y-auto">
            <!-- Header -->
            <div class="bg-gradient-to-r from-primary to-primary-dark text-white p-6 rounded-t-2xl sticky top-0 z-20">
                <div class="flex justify-between items-center">
                    <div>
                        <h3 class="text-2xl font-bold">Secure Checkout</h3>
                        <p class="text-white/80 text-sm mt-1">Complete your premium order</p>
                    </div>
                    <button onclick="closePaymentModal()" class="text-white/80 hover:text-white text-2xl transition-all hover:rotate-90">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>

            <div class="p-6">
                <!-- Order Summary Mini -->
                <div class="bg-gray-50 rounded-xl p-4 mb-6 border border-gray-200">
                    <div class="flex justify-between items-center text-sm mb-2">
                        <span class="text-gray-500">Order Items:</span>
                        <span class="font-bold text-primary">{{ $cartItems->sum('quantity') }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600 font-bold text-lg">Total Amount:</span>
                        <span class="text-secondary font-black text-2xl">₹{{ number_format($total, 2) }}</span>
                    </div>
                </div>

                <form id="paymentForm" onsubmit="return initiateCartPayment(event)">
                    @csrf
                    
                    <!-- Step 1: Billing Information -->
                    <div class="mb-8">
                        <h4 class="font-bold text-gray-800 mb-4 flex items-center">
                            <span class="w-6 h-6 bg-secondary text-white rounded-full text-sm flex items-center justify-center mr-2">1</span>
                            Billing Information
                        </h4>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Full Name <span class="text-red-500">*</span></label>
                                <input type="text" name="name" id="inputName" required value="{{ Auth::user()->name }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-secondary focus:border-transparent transition-all">
                                <small class="text-red-500 error-msg hidden" id="errorName"></small>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Email Address <span class="text-red-500">*</span></label>
                                <input type="email" name="email" id="inputEmail" required value="{{ Auth::user()->email }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-secondary focus:border-transparent transition-all">
                                <small class="text-red-500 error-msg hidden" id="errorEmail"></small>
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number <span class="text-red-500">*</span></label>
                                <div class="flex">
                                    <span class="inline-flex items-center px-4 py-3 bg-gray-100 border border-r-0 border-gray-300 rounded-l-lg text-gray-600">
                                        +91
                                    </span>
                                    <input type="tel" name="contact" id="inputContact" required minlength="10" maxlength="15"
                                           placeholder="Enter 10-digit mobile number"
                                           class="flex-1 px-4 py-3 border border-gray-300 rounded-r-lg focus:ring-2 focus:ring-secondary focus:border-transparent transition-all">
                                </div>
                                <small class="text-red-500 error-msg hidden" id="errorContact"></small>
                            </div>
                        </div>
                    </div>

                    <!-- Step 2: Delivery Address -->
                    <div class="mb-8">
                        <h4 class="font-bold text-gray-800 mb-4 flex items-center">
                            <span class="w-6 h-6 bg-secondary text-white rounded-full text-sm flex items-center justify-center mr-2">2</span>
                            Delivery Address
                        </h4>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Complete Address <span class="text-red-500">*</span></label>
                            <textarea name="address" id="inputAddress" required minlength="10" maxlength="500" rows="3"
                                      placeholder="Enter your complete delivery address including landmark, city, and PIN code"
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-secondary focus:border-transparent transition-all resize-none"></textarea>
                            <div class="flex justify-between mt-1">
                                <small class="text-red-500 error-msg hidden" id="errorAddress"></small>
                                <small class="text-gray-500 text-xs"><span id="addressCount">0</span>/500</small>
                            </div>
                        </div>
                    </div>

                    <!-- Step 3: Payment Method -->
                    <div class="mb-8">
                        <h4 class="font-bold text-gray-800 mb-4 flex items-center">
                            <span class="w-6 h-6 bg-secondary text-white rounded-full text-sm flex items-center justify-center mr-2">3</span>
                            Payment Method
                        </h4>

                        <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                            <label class="payment-method-card selected cursor-pointer">
                                <input type="radio" name="payment_method" value="upi" checked>
                                <div class="payment-method-content">
                                    <i class="fas fa-mobile-alt text-2xl mb-2 text-secondary"></i>
                                    <span class="font-medium">UPI</span>
                                    <small class="block text-xs text-gray-500 mt-1">GPay, PhonePe, Paytm</small>
                                </div>
                            </label>

                            <label class="payment-method-card cursor-pointer">
                                <input type="radio" name="payment_method" value="card">
                                <div class="payment-method-content">
                                    <i class="fas fa-credit-card text-2xl mb-2 text-gray-500"></i>
                                    <span class="font-medium">Credit/Debit Card</span>
                                    <small class="block text-xs text-gray-500 mt-1">Visa, Mastercard, RuPay</small>
                                </div>
                            </label>

                            <label class="payment-method-card cursor-pointer">
                                <input type="radio" name="payment_method" value="netbanking">
                                <div class="payment-method-content">
                                    <i class="fas fa-university text-2xl mb-2 text-gray-500"></i>
                                    <span class="font-medium">Net Banking</span>
                                    <small class="block text-xs text-gray-500 mt-1">All Major Banks</small>
                                </div>
                            </label>

                        </div>
                    </div>

                    <!-- UPI Details -->
                    <div id="upiDetails" class="mb-6 p-4 bg-blue-50 rounded-xl border border-blue-200">
                        <h5 class="font-bold text-blue-800 mb-3 flex items-center">
                            <i class="fas fa-mobile-alt mr-2"></i> Enter UPI Details
                        </h5>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">UPI ID <span class="text-red-500">*</span></label>
                            <div class="flex">
                                <input type="text" name="upi_id" id="inputUpiId" placeholder="yourname@upi"
                                       class="flex-1 px-4 py-3 border border-gray-300 rounded-l-lg focus:ring-2 focus:ring-secondary focus:border-transparent">
                                <span class="inline-flex items-center px-4 py-3 bg-gray-100 border border-l-0 border-gray-300 rounded-r-lg text-gray-600">
                                    @upi
                                </span>
                            </div>
                            <small class="text-red-500 error-msg hidden" id="errorUpiId"></small>
                        </div>
                    </div>

                    <!-- Card Details -->
                    <div id="cardDetails" class="mb-6 p-4 bg-purple-50 rounded-xl border border-purple-200 hidden">
                        <h5 class="font-bold text-purple-800 mb-3 flex items-center">
                            <i class="fas fa-credit-card mr-2"></i> Enter Card Details
                        </h5>
                        <div class="mb-3">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Card Number <span class="text-red-500">*</span></label>
                            <input type="text" name="card_number" id="inputCardNumber" placeholder="1234 5678 9012 3456" maxlength="19"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-secondary focus:border-transparent">
                            <small class="text-red-500 error-msg hidden" id="errorCardNumber"></small>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Expiry Date <span class="text-red-500">*</span></label>
                                <input type="text" name="card_expiry" id="inputCardExpiry" placeholder="MM/YY" maxlength="5"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-secondary focus:border-transparent">
                                <small class="text-red-500 error-msg hidden" id="errorCardExpiry"></small>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">CVV <span class="text-red-500">*</span></label>
                                <input type="password" name="card_cvv" id="inputCardCvv" placeholder="123" maxlength="4"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-secondary focus:border-transparent">
                                <small class="text-red-500 error-msg hidden" id="errorCardCvv"></small>
                            </div>
                        </div>
                    </div>

                    <!-- Net Banking Details -->
                    <div id="netbankingDetails" class="mb-6 p-4 bg-green-50 rounded-xl border border-green-200 hidden">
                        <h5 class="font-bold text-green-800 mb-3 flex items-center">
                            <i class="fas fa-university mr-2"></i> Select Bank
                        </h5>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Select Bank <span class="text-red-500">*</span></label>
                            <select name="bank_name" id="inputBankName" onchange="showBankForm()"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-secondary focus:border-transparent">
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
                        
                        <!-- Bank Form - Shows when bank is selected -->
                        <div id="bankFormDetails" class="mt-4 hidden">
                            <div class="bg-white p-4 rounded-xl border border-green-200">
                                <h6 class="font-bold text-green-800 mb-3"><i class="fas fa-lock mr-2"></i>Enter Bank Details</h6>
                                <div class="mb-3">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Account Number <span class="text-red-500">*</span></label>
                                    <input type="text" name="account_number" id="inputAccountNumber" placeholder="Enter your bank account number"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-secondary focus:border-transparent">
                                    <small class="text-red-500 error-msg hidden" id="errorAccountNumber"></small>
                                </div>
                                <div class="mb-3">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Confirm Account Number <span class="text-red-500">*</span></label>
                                    <input type="text" name="confirm_account_number" id="inputConfirmAccountNumber" placeholder="Re-enter account number"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-secondary focus:border-transparent">
                                    <small class="text-red-500 error-msg hidden" id="errorConfirmAccountNumber"></small>
                                </div>
                                <div class="mb-3">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">IFSC Code <span class="text-red-500">*</span></label>
                                    <input type="text" name="ifsc_code" id="inputIfscCode" placeholder="e.g., SBIN0001234" maxlength="11"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-secondary focus:border-transparent">
                                    <small class="text-red-500 error-msg hidden" id="errorIfscCode"></small>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Account Holder Name <span class="text-red-500">*</span></label>
                                    <input type="text" name="account_holder_name" id="inputAccountHolderName" placeholder="Name as per bank records"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-secondary focus:border-transparent">
                                    <small class="text-red-500 error-msg hidden" id="errorAccountHolderName"></small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Terms -->
                    <div class="mb-6">
                        <label class="flex items-start cursor-pointer">
                            <input type="checkbox" name="terms" id="termsCheckbox" required
                                   class="w-5 h-5 mt-0.5 text-secondary border-gray-300 rounded focus:ring-secondary">
                            <span class="ml-3 text-sm text-gray-600">
                                I agree to the <a href="{{ route('terms') }}" class="text-secondary hover:underline">Terms & Conditions</a>
                                and <a href="#" class="text-secondary hover:underline">Privacy Policy</a>
                            </span>
                        </label>
                    </div>

                    <!-- Error Messages -->
                    <div id="paymentErrors" class="hidden mb-4 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg">
                        <div class="flex items-center mb-2">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            <strong>Please fix the following errors:</strong>
                        </div>
                        <ul class="list-disc list-inside text-sm" id="errorList"></ul>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" id="payButton"
                            class="w-full bg-gradient-to-r from-secondary to-secondary-dark hover:from-secondary-dark hover:to-secondary text-white py-4 rounded-xl font-bold text-lg transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 flex items-center justify-center gap-3">
                        <i class="fas fa-lock"></i>
                        <span id="payButtonText">Pay ₹{{ number_format($total, 2) }}</span>
                    </button>
                    <p class="text-xs text-gray-500 text-center mt-3">By continuing, you agree to the Terms & Conditions.</p>
                </form>

                <!-- Security Badge -->
                <div class="flex items-center justify-center gap-2 mt-6 text-gray-500 text-sm">
                    <i class="fas fa-shield-alt text-green-500"></i>
                    <span>100% Secure Payment - Your data is encrypted</span>
                </div>
            </div>
        </div>
    </div>
    @endif

    <style>
        #paymentModal::-webkit-scrollbar {
            width: 8px;
        }
        #paymentModal::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        #paymentModal::-webkit-scrollbar-thumb {
            background: #F67325;
            border-radius: 4px;
        }
        .payment-method-card {
            cursor: pointer;
            display: block;
        }
        .payment-method-card input {
            display: none;
        }
        .payment-method-content {
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            padding: 15px;
            text-align: center;
            transition: all 0.3s ease;
            background: #f9fafb;
        }
        .payment-method-content i {
            font-size: 24px;
            color: #6b7280;
            margin-bottom: 5px;
        }
        .payment-method-content span {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #374151;
        }
        .payment-method-card.selected .payment-method-content {
            border-color: #F67325;
            background: #fff7ed;
        }
        .payment-method-card.selected .payment-method-content i {
            color: #F67325;
        }
        .payment-method-card:hover .payment-method-content {
            border-color: #F67325;
        }
        .border-red-500 {
            border-color: #ef4444 !important;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.remove-cart-btn').forEach(function(btn) {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();

                    const form = this.closest('form');
                    const title = this.getAttribute('data-title') || 'Remove item?';
                    const text = this.getAttribute('data-text') || 'This item will be removed from your cart.';

                    Swal.fire({
                        title: title,
                        text: text,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc3545',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Yes, remove it',
                        cancelButtonText: 'Cancel'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });

            // Handle Payment Method Selection (Mirrored from product-detail)
            const methodCards = document.querySelectorAll('.payment-method-card');
            methodCards.forEach(card => {
                card.addEventListener('click', function() {
                    methodCards.forEach(c => c.classList.remove('selected'));
                    this.classList.add('selected');
                    
                    const method = this.querySelector('input').value;
                    
                    document.getElementById('upiDetails').classList.add('hidden');
                    document.getElementById('cardDetails').classList.add('hidden');
                    document.getElementById('netbankingDetails').classList.add('hidden');
                    if (method === 'upi') document.getElementById('upiDetails').classList.remove('hidden');
                    if (method === 'card') document.getElementById('cardDetails').classList.remove('hidden');
                    if (method === 'netbanking') document.getElementById('netbankingDetails').classList.remove('hidden');
                });
            });

            // Form formatting
            document.getElementById('inputCardNumber')?.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\s/g, '').replace(/\D/g, '');
                let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
                e.target.value = formattedValue.substring(0, 19);
            });

            document.getElementById('inputCardExpiry')?.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, '');
                if (value.length >= 2) {
                    value = value.substring(0, 2) + '/' + value.substring(2, 4);
                }
                e.target.value = value;
            });

            document.getElementById('inputCardCvv')?.addEventListener('input', function(e) {
                e.target.value = e.target.value.replace(/\D/g, '').substring(0, 4);
            });

            document.getElementById('inputAddress').addEventListener('input', function() {
                document.getElementById('addressCount').textContent = this.value.length;
            });
            
            // IFSC Code formatting
            document.getElementById('inputIfscCode')?.addEventListener('input', function(e) {
                e.target.value = e.target.value.toUpperCase().replace(/[^A-Z0-9]/g, '').substring(0, 11);
            });
        });
        
        function showBankForm() {
            const bankName = document.getElementById('inputBankName').value;
            const bankForm = document.getElementById('bankFormDetails');
            if (bankName) {
                bankForm.classList.remove('hidden');
            } else {
                bankForm.classList.add('hidden');
            }
        }

        function openPaymentModal() {
            document.getElementById('paymentModal').classList.remove('hidden');
            document.getElementById('paymentModal').classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function closePaymentModal() {
            document.getElementById('paymentModal').classList.add('hidden');
            document.getElementById('paymentModal').classList.remove('flex');
            document.body.style.overflow = 'auto';
        }

        function validateCartForm() {
            let isValid = true;
            let errors = [];

            const name = document.getElementById('inputName');
            const email = document.getElementById('inputEmail');
            const contact = document.getElementById('inputContact');
            const address = document.getElementById('inputAddress');
            const terms = document.getElementById('termsCheckbox');

            document.querySelectorAll('.error-msg').forEach(el => el.classList.add('hidden'));
            document.querySelectorAll('.border-red-500').forEach(el => el.classList.remove('border-red-500'));
            document.getElementById('paymentErrors').classList.add('hidden');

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
                errors.push('Please enter a valid email address');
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
                errors.push('Please enter your complete delivery address');
                isValid = false;
            }

            const paymentMethod = document.querySelector('input[name="payment_method"]:checked')?.value;
            
            // UPI Validation
            if (paymentMethod === 'upi') {
                const upiId = document.getElementById('inputUpiId');
                if (!upiId.value.trim() || !upiId.value.includes('@')) {
                    document.getElementById('errorUpiId').classList.remove('hidden');
                    upiId.classList.add('border-red-500');
                    errors.push('Please enter a valid UPI ID (e.g., yourname@upi)');
                    isValid = false;
                }
            }
            
            // Card Validation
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
            
            // Net Banking Validation
            if (paymentMethod === 'netbanking') {
                const bankName = document.getElementById('inputBankName');
                if (!bankName.value.trim()) {
                    document.getElementById('errorBankName').classList.remove('hidden');
                    bankName.classList.add('border-red-500');
                    errors.push('Please select your bank');
                    isValid = false;
                } else {
                    // Validate bank form details
                    const accountNumber = document.getElementById('inputAccountNumber');
                    const confirmAccountNumber = document.getElementById('inputConfirmAccountNumber');
                    const ifscCode = document.getElementById('inputIfscCode');
                    const accountHolderName = document.getElementById('inputAccountHolderName');
                    
                    if (!accountNumber.value.trim() || accountNumber.value.length < 9) {
                        document.getElementById('errorAccountNumber').classList.remove('hidden');
                        accountNumber.classList.add('border-red-500');
                        errors.push('Please enter a valid account number');
                        isValid = false;
                    }
                    
                    if (!confirmAccountNumber.value.trim() || confirmAccountNumber.value !== accountNumber.value) {
                        document.getElementById('errorConfirmAccountNumber').classList.remove('hidden');
                        confirmAccountNumber.classList.add('border-red-500');
                        errors.push('Account numbers do not match');
                        isValid = false;
                    }
                    
                    const ifscRegex = /^[A-Z]{4}0[A-Z0-9]{6}$/;
                    if (!ifscRegex.test(ifscCode.value.trim())) {
                        document.getElementById('errorIfscCode').classList.remove('hidden');
                        ifscCode.classList.add('border-red-500');
                        errors.push('Please enter a valid IFSC code (e.g., SBIN0001234)');
                        isValid = false;
                    }
                    
                    if (!accountHolderName.value.trim() || accountHolderName.value.length < 2) {
                        document.getElementById('errorAccountHolderName').classList.remove('hidden');
                        accountHolderName.classList.add('border-red-500');
                        errors.push('Please enter account holder name');
                        isValid = false;
                    }
                }
            }
            
            if (!terms.checked) {
                errors.push('Please accept the Terms & Conditions');
                isValid = false;
            }

            if (!isValid) {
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

        async function showCartPaymentReview(formData) {
            const method = formData.get('payment_method');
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
                        <div><strong>Amount:</strong> ₹{{ number_format($total, 2) }}</div>
                        <div><strong>Items:</strong> {{ $cartItems->sum('quantity') }}</div>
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

        async function simulateCartGateway(formData) {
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
                        inputmode: 'numeric'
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

        async function initiateCartPayment(e) {
            e.preventDefault();

            if (!validateCartForm()) {
                return false;
            }

            const btn = document.getElementById('payButton');
            const btnText = document.getElementById('payButtonText');
            const formData = new FormData(e.target);

            const approvedReview = await showCartPaymentReview(formData);
            if (!approvedReview) {
                return false;
            }

            const approvedGateway = await simulateCartGateway(formData);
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

            console.log('Submitting payment...');
            console.log('Route:', "{{ route('payment.verify') }}");

            try {
                const response = await fetch("{{ route('payment.verify') }}", {
                    method: 'POST',
                    headers: { 
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': "{{ csrf_token() }}" 
                    },
                    body: JSON.stringify({
                        checkout_type: 'cart',
                        name: formData.get('name'),
                        email: formData.get('email'),
                        contact: formData.get('contact'),
                        address: formData.get('address'),
                        payment_method: formData.get('payment_method'),
                        upi_id: formData.get('upi_id'),
                    })
                });

                const result = await response.json();
                
                if (result.success) {
                    const orderId = result.order_id || 'N/A';
                    btn.disabled = false;
                    btnText.innerHTML = 'Pay ₹{{ number_format($total, 2) }}';
                    Swal.fire({
                        icon: 'success',
                        title: 'Order Placed Successfully!',
                        text: 'Your Order ID: ' + orderId,
                        confirmButtonColor: '#F67325',
                        confirmButtonText: 'View Order',
                        allowOutsideClick: false
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = "{{ route('payment.success') }}";
                        }
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Payment Failed',
                        text: result.message || 'Failed to process order. Please try again.',
                        confirmButtonColor: '#F67325'
                    });
                    btn.disabled = false;
                    btnText.innerHTML = 'Place Order & Pay ₹{{ number_format($total, 2) }}';
                }
                
            } catch (err) {
                console.error('Payment Error:', err);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Error: ' + err.message,
                    confirmButtonColor: '#F67325'
                });
                btn.disabled = false;
                btnText.innerHTML = 'Place Order & Pay ₹{{ number_format($total, 2) }}';
            }
            return false;
        }
    </script>
</x-guest-layout>
