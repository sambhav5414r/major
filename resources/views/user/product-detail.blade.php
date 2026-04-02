<x-guest-layout>
    <style>
        .old-truck-icon {
            width: 80px;
            height: 60px;
            margin: 0 auto;
        }
    </style>
    
    <!-- Page Header -->
    <section class="bg-gradient-to-br from-primary via-primary-dark to-primary text-white py-12 md:py-20 relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute inset-0" style="background-image: url('{{ asset('assets/images/about-hero.png') }}'); background-size: cover; background-position: center;"></div>
        </div>
        <div class="container mx-auto px-4 relative z-10">
            <div class="max-w-3xl">
                <nav class="text-sm mb-6" aria-label="Breadcrumb">
                    <ol class="flex items-center space-x-2 text-gray-300">
                        <li><a href="index.html" class="hover:text-[#F67325] transition-colors">Home</a></li>
                        <li><span class="mx-2">/</span></li>
                        <li><a href="products.html" class="hover:text-[#F67325] transition-colors">Products</a></li>
                        <li><span class="mx-2">/</span></li>
                        <li class="text-white" id="product-name-breadcrumb">Product Details</li>
                    </ol>
                </nav>
                <span class="inline-block bg-secondary/20 text-secondary px-4 py-2 rounded-full text-sm font-semibold mb-2 md:mb-3">Product Details</span>
                <h1 id="product-title-header" class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl xl:text-6xl font-extrabold mb-3 md:mb-4 leading-tight">Product Details</h1>
                <p class="text-base sm:text-lg md:text-xl lg:text-2xl text-gray-200 font-light mt-2 md:mt-3">Explore our premium food machinery solutions</p>
            </div>
        </div>
    </section>
     <!-- Breadcrumb -->
    <section class="bg-white border-b border-gray-200 py-4">
        <div class="container mx-auto px-4">
            <nav class="text-sm">
                <ol class="flex items-center space-x-2">
                    <li><a href="{{ route('home') }}" class="text-gray-500 hover:text-secondary transition-colors">Home</a></li>
                    <li><i class="fas fa-chevron-right text-gray-400 text-xs mx-2"></i></li>
                    <li><a href="{{ route('products') }}" class="text-gray-500 hover:text-secondary transition-colors">Products</a></li>
                    <li><i class="fas fa-chevron-right text-gray-400 text-xs mx-2"></i></li>
                    <li class="text-primary font-semibold">
                        {{ $product['title'] }}
                    </li>
                </ol>
            </nav>
        </div>
    </section>

    <!-- Product Hero Section -->
    <section class="section-padding bg-white">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
                <!-- Product Image -->
                <div class="animate-on-scroll">
                    @php
                        $productImage = asset('assets/images/Product (1).jpg');

                        if (!empty($product->image)) {
                            $productImage = str_starts_with($product->image, 'products/') && Storage::disk('public')->exists($product->image)
                                ? Storage::url($product->image)
                                : asset('assets/images/' . basename($product->image));
                        }
                    @endphp
                    <div class="bg-gray-50 rounded-xl p-8 shadow-lg">
                        <img id="product-image"
                            src="{{ $productImage }}"
                            alt="{{ $product->title }}"
                            class="w-full h-auto object-contain rounded-lg">
                    </div>
                </div>

                <!-- Product Info -->
                <div class="animate-on-scroll">
                    <h1 id="product-title"
                        class="text-4xl md:text-5xl font-extrabold text-primary mb-6 leading-tight">
                        {{ $product->title }}
                    </h1>
                    @if($product->price)
                    <div class="mb-8 p-4 bg-gradient-to-r from-green-50 to-emerald-50 border-l-4 border-green-500 rounded-lg shadow-md">
                        <div class="flex items-baseline justify-between">
                            <div>
                                <span class="text-sm font-semibold text-gray-600 uppercase tracking-wide">Starting Price</span>
                                <div class="text-4xl md:text-5xl font-black text-green-600 mt-1">₹{{ number_format($product->price, 0) }}</div>
                            </div>
                            <div class="text-right">
                                <span class="block text-2xl font-bold text-green-500">Inclusive</span>
                                <span class="text-xs text-gray-500">GST & Installation</span>
                            </div>
                        </div>
                    </div>
                    @endif
                    <p id="product-description" class="text-gray-600 text-lg mb-8 leading-relaxed">
                        With decades of expertise, VERTEX presents the world's finest Semi-Automatic Roti Making Machine. Crafted through meticulous research and innovative engineering, this compact yet powerful solution redefines efficiency with its advanced three-conveyor system and 360° roti baking technology. Designed for seamless operation, it features a precision-engineered motor and gearbox for optimal output and minimal maintenance, while superior-grade heating components ensure exceptional insulation and consistently flawless performance.
                    </p>

                    <!-- CTA Buttons -->
                    <div class="flex flex-col sm:flex-row gap-4 mb-8">
                        <form action="{{ route('cart.add') }}" method="POST" class="flex-1 sm:flex-none">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <button type="submit" class="w-full bg-[#F67325] hover:bg-[#D65F14] text-white px-8 py-3.5 rounded-lg font-semibold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 text-center">
                                <i class="fas fa-shopping-cart mr-2"></i> Add to Cart
                            </button>
                        </form>

                        <form action="{{ route('wishlist.toggle') }}" method="POST" class="flex-1 sm:flex-none">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            @php
                                $isInWishlist = Auth::user()->wishlists()->where('product_id', $product->id)->exists();
                            @endphp
                            <button type="submit" class="w-full bg-white border-2 border-[#F67325] text-[#F67325] px-8 py-3.5 rounded-lg font-semibold hover:bg-[#F67325] hover:text-white transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 text-center">
                                <i class="fas fa-heart mr-2 {{ $isInWishlist ? 'text-red-500' : '' }}"></i> {{ $isInWishlist ? 'In Wishlist' : 'Wishlist' }}
                            </button>
                        </form>

                        @if($product->price)
                            <a href="{{ route('checkout.product', $product->id) }}" class="flex-1 sm:flex-none bg-green-600 hover:bg-green-700 text-white px-8 py-3.5 rounded-lg font-semibold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 text-center inline-block">
                                <i class="fas fa-bolt mr-2"></i> Buy Now
                            </a>
                        @endif
                    </div>

                    <!-- Quick Features -->
                    <div class="grid grid-cols-2 gap-4 mb-8">
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <div class="text-3xl font-extrabold text-secondary mb-1" id="product-capacity">900</div>
                            <div class="text-gray-600 text-sm">Roti/Hour</div>
                        </div>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <div class="text-3xl font-extrabold text-secondary mb-1">360°</div>
                            <div class="text-gray-600 text-sm">Baking Technology</div>
                        </div>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <div class="text-3xl font-extrabold text-secondary mb-1">SS304</div>
                            <div class="text-gray-600 text-sm">Stainless Steel</div>
                        </div>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <div class="text-3xl font-extrabold text-secondary mb-1">Auto</div>
                            <div class="text-gray-600 text-sm">Fully Automatic</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Product USPs Section -->
    <section class="section-padding bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12 animate-on-scroll">
                <span class="inline-block text-secondary font-semibold text-sm uppercase tracking-wider mb-4">Product Features</span>
                <h2 class="text-4xl md:text-5xl font-extrabold text-primary mb-6">Why Choose This Product?</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
                <!-- USP 1 -->
                <div class="bg-white p-8 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 animate-on-scroll">
                    <div class="w-16 h-16 bg-gradient-to-br from-secondary to-secondary-light rounded-xl flex items-center justify-center mb-6">
                        <i class="fas fa-fire text-3xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold text-primary mb-4">360° Uniform Roti Baking</h3>
                    <p class="text-gray-600 leading-relaxed">Unlike conventional machines that heat rotis from only two sides, VERTEX's revolutionary 360° baking technology ensures uniform heat distribution from all angles. This guarantees perfectly cooked rotis with enhanced texture, taste, and consistency.</p>
                </div>

                <!-- USP 2 -->
                <div class="bg-white p-8 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 animate-on-scroll">
                    <div class="w-16 h-16 bg-gradient-to-br from-secondary to-secondary-light rounded-xl flex items-center justify-center mb-6">
                        <i class="fas fa-truck text-3xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold text-primary mb-4">Portable & Ideal for Hotels & Caterers</h3>
                    <p class="text-gray-600 leading-relaxed">Designed for hotels, restaurants, and caterers, this machine offers unparalleled mobility. Its lightweight, compact structure allows for easy transportation, even to remote locations, making it a perfect fit for businesses where space and flexibility are paramount.</p>
                </div>

                <!-- USP 3 -->
                <div class="bg-white p-8 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 animate-on-scroll">
                    <div class="w-16 h-16 bg-gradient-to-br from-secondary to-secondary-light rounded-xl flex items-center justify-center mb-6">
                        <i class="fas fa-tools text-3xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold text-primary mb-4">Low Maintenance</h3>
                    <p class="text-gray-600 leading-relaxed">Built for seamless operation, this machine features fewer moving parts, reducing noise, vibration, and maintenance efforts. With 50% fewer burners and electrical components than traditional models, it ensures long-lasting performance with minimal upkeep.</p>
                </div>
            </div>

            <!-- Additional Features Grid -->
            <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-lg text-center hover:shadow-lg transition-all duration-300 animate-on-scroll">
                    <div class="w-12 h-12 bg-primary/10 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-compress-arrows-alt text-2xl text-secondary"></i>
                    </div>
                    <h4 class="font-bold text-primary mb-2">Compact Design</h4>
                </div>
                <div class="bg-white p-6 rounded-lg text-center hover:shadow-lg transition-all duration-300 animate-on-scroll">
                    <div class="w-12 h-12 bg-primary/10 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-bolt text-2xl text-secondary"></i>
                    </div>
                    <h4 class="font-bold text-primary mb-2">Up to 50% Electricity Savings</h4>
                </div>
                <div class="bg-white p-6 rounded-lg text-center hover:shadow-lg transition-all duration-300 animate-on-scroll">
                    <div class="w-12 h-12 bg-primary/10 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-gas-pump text-2xl text-secondary"></i>
                    </div>
                    <h4 class="font-bold text-primary mb-2">Up to 50% Gas Efficiency</h4>
                </div>
            </div>
        </div>
    </section>

    <!-- Technical Specifications -->
    <section class="section-padding bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12 animate-on-scroll">
                <span class="inline-block text-secondary font-semibold text-sm uppercase tracking-wider mb-4">Specifications</span>
                <h2 class="text-4xl md:text-5xl font-extrabold text-primary mb-6">Technical Specifications</h2>
            </div>

            <div class="max-w-5xl mx-auto">
                <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-primary text-white">
                                <tr>
                                    <th class="px-6 py-4 text-left font-semibold">Specification</th>
                                    <th class="px-6 py-4 text-left font-semibold">Details</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-primary">Model No.</td>
                                    <td class="px-6 py-4 text-gray-600" id="spec-model">ARM900</td>
                                </tr>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-primary">Production Capacity</td>
                                    <td class="px-6 py-4 text-gray-600" id="spec-capacity">900 Roti/Hour</td>
                                </tr>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-primary">Roti Size</td>
                                    <td class="px-6 py-4 text-gray-600">Adjustable 2" to 7.5"</td>
                                </tr>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-primary">Roti Thickness</td>
                                    <td class="px-6 py-4 text-gray-600">Adjustable 1.2 to 3mm</td>
                                </tr>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-primary">Roti Weight</td>
                                    <td class="px-6 py-4 text-gray-600">Adjustable 15 to 60 Gms.</td>
                                </tr>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-primary">Pressing Technology</td>
                                    <td class="px-6 py-4 text-gray-600">Inclined</td>
                                </tr>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-primary">Hot Press</td>
                                    <td class="px-6 py-4 text-gray-600">Yes</td>
                                </tr>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-primary">Electric Supply</td>
                                    <td class="px-6 py-4 text-gray-600">230 Volt 1 Phase</td>
                                </tr>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-primary">Electric Load Required</td>
                                    <td class="px-6 py-4 text-gray-600">5 HP / 3.75 kW</td>
                                </tr>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-primary">Gas Connection</td>
                                    <td class="px-6 py-4 text-gray-600">LPG or PNG</td>
                                </tr>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-primary">Gas Consumption</td>
                                    <td class="px-6 py-4 text-gray-600">1.8 to 2 Kg. / Hr.</td>
                                </tr>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-primary">Gas Pressure Required</td>
                                    <td class="px-6 py-4 text-gray-600">7 psi.</td>
                                </tr>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-primary">All Contact Parts</td>
                                    <td class="px-6 py-4 text-gray-600">SS304 or Food Grade</td>
                                </tr>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-primary">All Guards</td>
                                    <td class="px-6 py-4 text-gray-600">SS304</td>
                                </tr>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-primary">Chassis & Panel</td>
                                    <td class="px-6 py-4 text-gray-600">MS</td>
                                </tr>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-primary">Motor</td>
                                    <td class="px-6 py-4 text-gray-600">Godrej / Crompton / Equivalent</td>
                                </tr>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-primary">Gear Box</td>
                                    <td class="px-6 py-4 text-gray-600">Elecon or HST</td>
                                </tr>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-primary">Machine Size</td>
                                    <td class="px-6 py-4 text-gray-600">5' 9" (L) x 2' 8" (W) x 4' 9" (H) Ft.</td>
                                </tr>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-primary">Machine Weight</td>
                                    <td class="px-6 py-4 text-gray-600">380 Kg.</td>
                                </tr>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-primary">Packing Size</td>
                                    <td class="px-6 py-4 text-gray-600">6' 2" (L) x 3' 2" (W) x 5' 2" (H) Ft.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Video Section (Optional) -->
    <section class="section-padding bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto animate-on-scroll">
                <div class="text-center mb-8">
                    <span class="inline-block text-secondary font-semibold text-sm uppercase tracking-wider mb-4">Watch It In Action</span>
                    <h2 class="text-3xl md:text-4xl font-extrabold text-primary mb-6">Product Demonstration</h2>
                </div>
                <div class="bg-white rounded-xl shadow-lg overflow-hidden p-4">
                    <div class="aspect-video bg-gray-900 rounded-lg flex items-center justify-center">
                        <div class="text-center text-white">
                            <i class="fas fa-play-circle text-6xl mb-4 opacity-50"></i>
                            <p class="text-lg">Video Coming Soon</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="section-padding bg-gradient-to-br from-primary via-primary-dark to-primary text-white">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-4xl md:text-5xl font-extrabold mb-6 animate-on-scroll">Ready to Transform Your Production?</h2>
            <p class="text-xl mb-10 text-gray-200 animate-on-scroll max-w-2xl mx-auto">Get in touch with us today for a customized solution tailored to your business needs</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center animate-on-scroll">
                <a href="{{ route('contact') }}" class="bg-secondary text-white px-10 py-4 rounded-lg text-lg font-semibold hover:bg-secondary-light transition-all duration-300 shadow-xl hover:shadow-2xl transform hover:-translate-y-1">Contact Us</a>
                <a href="{{ route('products') }}" class="bg-white/10 backdrop-blur-sm text-white border-2 border-white/30 px-10 py-4 rounded-lg text-lg font-semibold hover:bg-white/20 transition-all duration-300">View All Products</a>
            </div>
        </div>
    </section>

    <!-- Payment Modal -->
    <div id="paymentModal" class="fixed inset-0 bg-black/60 z-[9999] hidden items-center justify-center overflow-y-auto py-4 px-2">
        <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full mx-auto my-4 md:my-8 max-h-[95vh] overflow-y-auto">
            <!-- Header -->
            <div class="bg-gradient-to-r from-[#F67325] to-[#D65F14] text-white p-6 rounded-t-2xl">
                <div class="flex justify-between items-center">
                    <div>
                        <h3 class="text-2xl font-bold">Checkout</h3>
                        <p class="text-white/80 text-sm mt-1">Complete your order securely</p>
                    </div>
                    <button onclick="closePaymentModal()" class="text-white/80 hover:text-white text-2xl">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>

            <div class="p-6">
                <!-- Order Summary -->
                <div class="bg-gray-50 rounded-xl p-4 mb-6 border border-gray-200">
                    <h4 class="font-bold text-gray-800 mb-3 flex items-center">
                        <i class="fas fa-shopping-bag mr-2 text-[#F67325]"></i> Order Summary
                    </h4>
                    <div class="flex items-start gap-4">
                        @if($product->image)
                            <img src="{{ Storage::url($product->image) }}" alt="{{ $product->title }}"
                                 class="w-20 h-20 object-cover rounded-lg">
                        @else
                            <div class="w-20 h-20 bg-gray-200 rounded-lg flex items-center justify-center">
                                <i class="fas fa-image text-gray-400 text-2xl"></i>
                            </div>
                        @endif
                        <div class="flex-1">
                            <h5 class="font-semibold text-gray-800">{{ $product->title }}</h5>
                            <p class="text-sm text-gray-500 mt-1">{{ Str::limit($product->description, 80) }}</p>
                        </div>
                    </div>
                    <div class="border-t border-gray-200 mt-4 pt-4">
                        <div class="flex justify-between text-sm mb-2">
                            <span class="text-gray-600">Product Price</span>
                            <span class="text-gray-800">₹{{ number_format($product->price, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-sm mb-2">
                            <span class="text-gray-600">Delivery</span>
                            <span class="text-green-600 font-medium">FREE</span>
                        </div>
                        <div class="flex justify-between text-lg font-bold mt-3 pt-3 border-t border-gray-200">
                            <span class="text-gray-800">Total Amount</span>
                            <span class="text-[#F67325]">₹{{ number_format($product->price, 2) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Form -->
                <form id="paymentForm" onsubmit="return initiatePayment(event)">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    <!-- Contact Information -->
                    <div class="mb-6">
                        <h4 class="font-bold text-gray-800 mb-4 flex items-center">
                            <span class="w-6 h-6 bg-[#F67325] text-white rounded-full text-sm flex items-center justify-center mr-2">1</span>
                            Contact Information
                        </h4>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Full Name <span class="text-red-500">*</span></label>
                                <input type="text" name="name" id="inputName" required minlength="2" maxlength="100"
                                       placeholder="Enter your full name"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#F67325] focus:border-transparent transition-all">
                                <small class="text-red-500 error-msg hidden" id="errorName"></small>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Email Address <span class="text-red-500">*</span></label>
                                <input type="email" name="email" id="inputEmail" required placeholder="your@email.com"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#F67325] focus:border-transparent transition-all">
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
                                           class="flex-1 px-4 py-3 border border-gray-300 rounded-r-lg focus:ring-2 focus:ring-[#F67325] focus:border-transparent transition-all">
                                </div>
                                <small class="text-red-500 error-msg hidden" id="errorContact"></small>
                            </div>
                        </div>
                    </div>

                    <!-- Delivery Address -->
                    <div class="mb-6">
                        <h4 class="font-bold text-gray-800 mb-4 flex items-center">
                            <span class="w-6 h-6 bg-[#F67325] text-white rounded-full text-sm flex items-center justify-center mr-2">2</span>
                            Delivery Address
                        </h4>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Complete Address <span class="text-red-500">*</span></label>
                            <textarea name="address" id="inputAddress" required minlength="10" maxlength="500" rows="3"
                                      placeholder="Enter your complete delivery address including landmark, city, and PIN code"
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#F67325] focus:border-transparent transition-all resize-none"></textarea>
                            <div class="flex justify-between mt-1">
                                <small class="text-red-500 error-msg hidden" id="errorAddress"></small>
                                <small class="text-gray-500 text-xs"><span id="addressCount">0</span>/500</small>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Method -->
                    <div class="mb-6">
                        <h4 class="font-bold text-gray-800 mb-4 flex items-center">
                            <span class="w-6 h-6 bg-[#F67325] text-white rounded-full text-sm flex items-center justify-center mr-2">3</span>
                            Payment Method
                        </h4>

                        <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                            <label class="payment-method-card selected cursor-pointer">
                                <input type="radio" name="payment_method" value="upi" checked>
                                <div class="payment-method-content">
                                    <i class="fas fa-mobile-alt text-2xl mb-2 text-[#F67325]"></i>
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
                                       class="flex-1 px-4 py-3 border border-gray-300 rounded-l-lg focus:ring-2 focus:ring-[#F67325] focus:border-transparent">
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
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#F67325] focus:border-transparent">
                            <small class="text-red-500 error-msg hidden" id="errorCardNumber"></small>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Expiry Date <span class="text-red-500">*</span></label>
                                <input type="text" name="card_expiry" id="inputCardExpiry" placeholder="MM/YY" maxlength="5"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#F67325] focus:border-transparent">
                                <small class="text-red-500 error-msg hidden" id="errorCardExpiry"></small>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">CVV <span class="text-red-500">*</span></label>
                                <input type="password" name="card_cvv" id="inputCardCvv" placeholder="123" maxlength="4"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#F67325] focus:border-transparent">
                                <small class="text-red-500 error-msg hidden" id="errorCardCvv"></small>
                            </div>
                        </div>
                        <div class="mt-3">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Cardholder Name <span class="text-red-500">*</span></label>
                            <input type="text" name="card_name" id="inputCardName" placeholder="Name on card"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#F67325] focus:border-transparent">
                            <small class="text-red-500 error-msg hidden" id="errorCardName"></small>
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
                        
                        <!-- Bank Form - Shows when bank is selected -->
                        <div id="bankFormDetails" class="mt-4 hidden">
                            <div class="bg-white p-4 rounded-xl border border-green-200">
                                <h6 class="font-bold text-green-800 mb-3"><i class="fas fa-lock mr-2"></i>Enter Bank Details</h6>
                                <div class="mb-3">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Account Number <span class="text-red-500">*</span></label>
                                    <input type="text" name="account_number" id="inputAccountNumber" placeholder="Enter your bank account number"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#F67325] focus:border-transparent">
                                    <small class="text-red-500 error-msg hidden" id="errorAccountNumber"></small>
                                </div>
                                <div class="mb-3">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Confirm Account Number <span class="text-red-500">*</span></label>
                                    <input type="text" name="confirm_account_number" id="inputConfirmAccountNumber" placeholder="Re-enter account number"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#F67325] focus:border-transparent">
                                    <small class="text-red-500 error-msg hidden" id="errorConfirmAccountNumber"></small>
                                </div>
                                <div class="mb-3">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">IFSC Code <span class="text-red-500">*</span></label>
                                    <input type="text" name="ifsc_code" id="inputIfscCode" placeholder="e.g., SBIN0001234" maxlength="11"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#F67325] focus:border-transparent">
                                    <small class="text-red-500 error-msg hidden" id="errorIfscCode"></small>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Account Holder Name <span class="text-red-500">*</span></label>
                                    <input type="text" name="account_holder_name" id="inputAccountHolderName" placeholder="Name as per bank records"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#F67325] focus:border-transparent">
                                    <small class="text-red-500 error-msg hidden" id="errorAccountHolderName"></small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Terms -->
                    <div class="mb-6">
                        <label class="flex items-start cursor-pointer">
                            <input type="checkbox" name="terms" id="termsCheckbox" required
                                   class="w-5 h-5 mt-0.5 text-[#F67325] border-gray-300 rounded focus:ring-[#F67325]">
                            <span class="ml-3 text-sm text-gray-600">
                                I agree to the <a href="{{ route('terms') }}" class="text-[#F67325] hover:underline">Terms & Conditions</a>
                                and <a href="#" class="text-[#F67325] hover:underline">Privacy Policy</a>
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
                            class="w-full bg-gradient-to-r from-[#F67325] to-[#D65F14] hover:from-[#D65F14] hover:to-[#F67325] text-white py-4 rounded-xl font-bold text-lg transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 flex items-center justify-center gap-3">
                        <i class="fas fa-lock"></i>
                        <span id="payButtonText">Pay ₹{{ number_format($product->price, 2) }}</span>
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

    <script>
        function openPaymentModal() {
            document.getElementById('paymentModal').classList.remove('hidden');
            document.getElementById('paymentModal').classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function closePaymentModal() {
            document.getElementById('paymentModal').classList.add('hidden');
            document.getElementById('paymentModal').classList.remove('flex');
            document.body.style.overflow = 'auto';
            resetForm();
        }

        function showBankForm() {
            const bankName = document.getElementById('inputBankName').value;
            const bankForm = document.getElementById('bankFormDetails');
            if (bankName) {
                bankForm.classList.remove('hidden');
            } else {
                bankForm.classList.add('hidden');
            }
        }

        function resetForm() {
            document.getElementById('paymentForm').reset();
            document.querySelectorAll('.error-msg').forEach(el => {
                el.textContent = '';
                el.classList.add('hidden');
            });
            document.querySelectorAll('.border-red-500').forEach(el => el.classList.remove('border-red-500'));
            document.getElementById('paymentErrors').classList.add('hidden');
            document.getElementById('payButton').disabled = false;
            document.getElementById('payButtonText').textContent = 'Pay ₹{{ number_format($product->price, 2) }}';
            
            // Reset payment method selection
            document.querySelectorAll('.payment-method-card').forEach(card => card.classList.remove('selected'));
            document.querySelector('.payment-method-card input[value="upi"]').closest('.payment-method-card').classList.add('selected');
            
            // Hide all payment details, show UPI by default
            document.getElementById('upiDetails').classList.remove('hidden');
            document.getElementById('cardDetails').classList.add('hidden');
            document.getElementById('netbankingDetails').classList.add('hidden');
            document.getElementById('bankFormDetails').classList.add('hidden');
        }

        function validateForm() {
            let isValid = true;
            let errors = [];

            const name = document.getElementById('inputName');
            const email = document.getElementById('inputEmail');
            const contact = document.getElementById('inputContact');
            const address = document.getElementById('inputAddress');
            const terms = document.getElementById('termsCheckbox');

            document.querySelectorAll('.error-msg').forEach(el => {
                el.textContent = '';
                el.classList.add('hidden');
            });
            document.querySelectorAll('.border-red-500').forEach(el => el.classList.remove('border-red-500'));

            if (!name.value.trim() || name.value.trim().length < 2) {
                document.getElementById('errorName').textContent = 'Please enter a valid name (at least 2 characters)';
                document.getElementById('errorName').classList.remove('hidden');
                name.classList.add('border-red-500');
                errors.push('Please enter your full name');
                isValid = false;
            }

            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email.value)) {
                document.getElementById('errorEmail').textContent = 'Please enter a valid email address';
                document.getElementById('errorEmail').classList.remove('hidden');
                email.classList.add('border-red-500');
                errors.push('Please enter a valid email address');
                isValid = false;
            }

            const phoneRegex = /^[0-9]{10,15}$/;
            const cleanPhone = contact.value.replace(/[\s-]/g, '');
            if (!phoneRegex.test(cleanPhone)) {
                document.getElementById('errorContact').textContent = 'Please enter a valid 10-digit phone number';
                document.getElementById('errorContact').classList.remove('hidden');
                contact.classList.add('border-red-500');
                errors.push('Please enter a valid phone number');
                isValid = false;
            }

            if (!address.value.trim() || address.value.trim().length < 10) {
                document.getElementById('errorAddress').textContent = 'Please enter a complete address (at least 10 characters)';
                document.getElementById('errorAddress').classList.remove('hidden');
                address.classList.add('border-red-500');
                errors.push('Please enter your complete delivery address');
                isValid = false;
            }

            // Payment method specific validation
            const paymentMethod = document.querySelector('input[name="payment_method"]:checked')?.value;
            
            if (paymentMethod === 'upi') {
                const upiId = document.getElementById('inputUpiId');
                const upiRegex = /^[a-zA-Z0-9._-]+@[a-zA-Z]{2,}$/;
                if (!upiId.value.trim() || !upiRegex.test(upiId.value.trim())) {
                    document.getElementById('errorUpiId').textContent = 'Please enter a valid UPI ID (e.g., yourname@upi)';
                    document.getElementById('errorUpiId').classList.remove('hidden');
                    upiId.classList.add('border-red-500');
                    errors.push('Please enter a valid UPI ID');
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
                    document.getElementById('errorCardNumber').textContent = 'Please enter a valid 16-digit card number';
                    document.getElementById('errorCardNumber').classList.remove('hidden');
                    cardNumber.classList.add('border-red-500');
                    errors.push('Card number must be exactly 16 digits');
                    isValid = false;
                }
                
                if (!expiryMatch) {
                    document.getElementById('errorCardExpiry').textContent = 'Please enter valid expiry (MM/YY)';
                    document.getElementById('errorCardExpiry').classList.remove('hidden');
                    cardExpiry.classList.add('border-red-500');
                    errors.push('Please enter valid card expiry date');
                    isValid = false;
                } else {
                    const expiryMonth = Number(expiryMatch[1]);
                    const expiryYear = 2000 + Number(expiryMatch[2]);
                    const today = new Date();
                    const currentMonth = today.getMonth() + 1;
                    const currentYear = today.getFullYear();

                    if (expiryYear < currentYear || (expiryYear === currentYear && expiryMonth < currentMonth)) {
                        document.getElementById('errorCardExpiry').textContent = 'Card expiry date cannot be in the past';
                        document.getElementById('errorCardExpiry').classList.remove('hidden');
                        cardExpiry.classList.add('border-red-500');
                        errors.push('Card expiry date cannot be in the past');
                        isValid = false;
                    }
                }
                
                if (!/^\d{3,4}$/.test(cvvValue)) {
                    document.getElementById('errorCardCvv').textContent = 'CVV must be 3 or 4 digits';
                    document.getElementById('errorCardCvv').classList.remove('hidden');
                    cardCvv.classList.add('border-red-500');
                    errors.push('CVV must be 3 or 4 digits');
                    isValid = false;
                }
                
                if (!cardName.value.trim() || cardName.value.trim().length < 2) {
                    document.getElementById('errorCardName').textContent = 'Please enter cardholder name';
                    document.getElementById('errorCardName').classList.remove('hidden');
                    cardName.classList.add('border-red-500');
                    errors.push('Please enter cardholder name');
                    isValid = false;
                }
            }
            
            if (paymentMethod === 'netbanking') {
                const bankName = document.getElementById('inputBankName');
                if (!bankName.value.trim()) {
                    document.getElementById('errorBankName').textContent = 'Please select a bank';
                    document.getElementById('errorBankName').classList.remove('hidden');
                    bankName.classList.add('border-red-500');
                    errors.push('Please select a bank');
                    isValid = false;
                } else {
                    const accountNumber = document.getElementById('inputAccountNumber');
                    const confirmAccountNumber = document.getElementById('inputConfirmAccountNumber');
                    const ifscCode = document.getElementById('inputIfscCode');
                    const accountHolderName = document.getElementById('inputAccountHolderName');
                    
                    if (!accountNumber.value.trim() || accountNumber.value.length < 9) {
                        document.getElementById('errorAccountNumber').textContent = 'Please enter a valid account number (min 9 digits)';
                        document.getElementById('errorAccountNumber').classList.remove('hidden');
                        accountNumber.classList.add('border-red-500');
                        errors.push('Please enter a valid account number');
                        isValid = false;
                    }
                    
                    if (!confirmAccountNumber.value.trim() || confirmAccountNumber.value !== accountNumber.value) {
                        document.getElementById('errorConfirmAccountNumber').textContent = 'Account numbers do not match';
                        document.getElementById('errorConfirmAccountNumber').classList.remove('hidden');
                        confirmAccountNumber.classList.add('border-red-500');
                        errors.push('Account numbers do not match');
                        isValid = false;
                    }
                    
                    const ifscRegex = /^[A-Z]{4}0[A-Z0-9]{6}$/;
                    if (!ifscRegex.test(ifscCode.value.trim())) {
                        document.getElementById('errorIfscCode').textContent = 'Please enter a valid IFSC code (e.g., SBIN0001234)';
                        document.getElementById('errorIfscCode').classList.remove('hidden');
                        ifscCode.classList.add('border-red-500');
                        errors.push('Please enter a valid IFSC code');
                        isValid = false;
                    }
                    
                    if (!accountHolderName.value.trim() || accountHolderName.value.length < 2) {
                        document.getElementById('errorAccountHolderName').textContent = 'Please enter account holder name';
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

        async function showProductPaymentReview(formData) {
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
                        <div><strong>Amount:</strong> ₹{{ number_format($product->price, 2) }}</div>
                        <div><strong>Product:</strong> {{ addslashes($product->title) }}</div>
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

        async function simulateProductGateway(formData) {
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

        async function initiatePayment(e) {
            e.preventDefault();

            if (!validateForm()) {
                return false;
            }

            const form = document.getElementById('paymentForm');
            const formData = new FormData(form);
            const errorsDiv = document.getElementById('paymentErrors');
            const payButton = document.getElementById('payButton');
            const payButtonText = document.getElementById('payButtonText');

            errorsDiv.classList.add('hidden');

            const approvedReview = await showProductPaymentReview(formData);
            if (!approvedReview) {
                return false;
            }

            const approvedGateway = await simulateProductGateway(formData);
            if (!approvedGateway) {
                Swal.fire({
                    icon: 'info',
                    title: 'Payment Cancelled',
                    text: 'Your order was not placed because the payment was cancelled.',
                    confirmButtonColor: '#F67325'
                });
                return false;
            }

            payButton.disabled = true;
            payButtonText.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Verifying Payment...';

            try {
                const response = await fetch('{{ route("payment.verify") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        product_id: formData.get('product_id'),
                        name: formData.get('name'),
                        email: formData.get('email'),
                        contact: formData.get('contact'),
                        address: formData.get('address'),
                        payment_method: formData.get('payment_method'),
                    }),
                });

                const data = await response.json();

                if (data.success) {
                    const orderId = data.order_id || 'N/A';
                    payButton.disabled = false;
                    payButtonText.innerHTML = 'Pay ₹{{ number_format($product->price, 2) }}';
                    Swal.fire({
                        icon: 'success',
                        title: 'Order Placed Successfully!',
                        text: 'Your Order ID: ' + orderId,
                        confirmButtonColor: '#F67325',
                        confirmButtonText: 'View Order',
                        allowOutsideClick: false
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = '{{ route("payment.success") }}';
                        }
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Payment Failed',
                        text: data.message || 'Something went wrong. Please try again.',
                        confirmButtonColor: '#F67325'
                    });
                    payButton.disabled = false;
                    payButtonText.innerHTML = 'Pay ₹{{ number_format($product->price, 2) }}';
                }

            } catch (error) {
                console.error('Payment Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Error: ' + error.message,
                    confirmButtonColor: '#F67325'
                });
                payButton.disabled = false;
                payButtonText.innerHTML = 'Pay ₹{{ number_format($product->price, 2) }}';
            }

            return false;
        }

        document.getElementById('paymentModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closePaymentModal();
            }
        });

        // Payment method change handler
        document.querySelectorAll('.payment-method-card input').forEach(input => {
            input.addEventListener('change', function() {
                // Update selected state
                document.querySelectorAll('.payment-method-card').forEach(card => {
                    card.classList.remove('selected');
                    card.querySelector('i').classList.remove('text-[#F67325]');
                    card.querySelector('i').classList.add('text-gray-500');
                });
                this.closest('.payment-method-card').classList.add('selected');
                this.closest('.payment-method-card').querySelector('i').classList.remove('text-gray-500');
                this.closest('.payment-method-card').querySelector('i').classList.add('text-[#F67325]');
                
                // Show/hide payment method forms
                const method = this.value;
                document.getElementById('upiDetails').classList.add('hidden');
                document.getElementById('cardDetails').classList.add('hidden');
                document.getElementById('netbankingDetails').classList.add('hidden');
                if (method === 'upi') {
                    document.getElementById('upiDetails').classList.remove('hidden');
                } else if (method === 'card') {
                    document.getElementById('cardDetails').classList.remove('hidden');
                } else if (method === 'netbanking') {
                    document.getElementById('netbankingDetails').classList.remove('hidden');
                }
            });
        });

        // Card number formatting
        document.getElementById('inputCardNumber')?.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\s/g, '').replace(/\D/g, '');
            let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
            e.target.value = formattedValue.substring(0, 19);
        });

        // Card expiry formatting
        document.getElementById('inputCardExpiry')?.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length >= 2) {
                value = value.substring(0, 2) + '/' + value.substring(2, 4);
            }
            e.target.value = value;
        });

        // CVV - numbers only
        document.getElementById('inputCardCvv')?.addEventListener('input', function(e) {
            e.target.value = e.target.value.replace(/\D/g, '').substring(0, 4);
        });

        document.getElementById('inputAddress').addEventListener('input', function() {
            document.getElementById('addressCount').textContent = this.value.length;
        });
    </script>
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
        #paymentModal > div:first-child::-webkit-scrollbar {
            width: 8px;
        }
        #paymentModal > div:first-child::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        #paymentModal > div:first-child::-webkit-scrollbar-thumb {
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
</x-guest-layout>
