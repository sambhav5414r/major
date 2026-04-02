<x-guest-layout>
    <!-- Page Header -->
    <section class="bg-gradient-to-br from-secondary via-secondary-dark to-secondary text-white py-12 md:py-20 relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute inset-0" style="background-image: url('{{ asset('assets/images/about-hero.png') }}'); background-size: cover; background-position: center;"></div>
        </div>
        <div class="container mx-auto px-4 relative z-10 text-center">
            <span class="inline-block bg-white/20 text-white px-4 py-2 rounded-full text-sm font-semibold mb-3">Your Favorites</span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold mb-4">Your Wishlist</h1>
            <p class="text-lg md:text-xl text-gray-100 font-light max-w-2xl mx-auto">Keep track of the machinery you're interested in</p>
        </div>
    </section>

    <!-- Wishlist Section -->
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

            @if($wishlistItems->isEmpty())
                <div class="bg-white rounded-3xl p-12 text-center shadow-sm border border-gray-100 max-w-2xl mx-auto">
                    <div class="w-24 h-24 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-heart text-4xl text-gray-300"></i>
                    </div>
                    <h2 class="text-3xl font-bold text-primary mb-4">Your wishlist is empty</h2>
                    <p class="text-gray-500 mb-8 text-lg">Add some of our premium products to your favorites to view them later.</p>
                    <a href="{{ route('products') }}" class="inline-flex items-center bg-primary hover:bg-primary-dark text-white px-8 py-4 rounded-xl font-bold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                        <i class="fas fa-search mr-2"></i> Browse Products
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                    @foreach($wishlistItems as $item)
                        <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl border border-gray-100 transition-all duration-300 group">
                            <!-- Image Container -->
                            <div class="relative aspect-square bg-gray-50 p-6 flex items-center justify-center overflow-hidden">
                                <img src="{{ str_starts_with($item->product->image, 'products/') ? Storage::url($item->product->image) : asset('assets/images/' . $item->product->image) }}" 
                                     alt="{{ $item->product->title }}" 
                                     class="w-full h-full object-contain transform group-hover:scale-110 transition-transform duration-500">
                                
                                <form action="{{ route('wishlist.toggle') }}" method="POST" class="absolute top-4 right-4">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $item->product_id }}">
                                    <button type="submit" class="w-10 h-10 bg-white/90 backdrop-blur-sm text-red-500 rounded-full shadow-lg flex items-center justify-center hover:bg-red-500 hover:text-white transition-all duration-300">
                                        <i class="fas fa-heart"></i>
                                    </button>
                                </form>
                            </div>

                            <!-- Content -->
                            <div class="p-6">
                                <h3 class="text-lg font-bold text-primary mb-2 line-clamp-1">{{ $item->product->title }}</h3>
                                <div class="text-2xl font-black text-secondary mb-6">₹{{ number_format($item->product->price, 2) }}</div>
                                
                                <div class="grid grid-cols-2 gap-3">
                                    <a href="{{ route('product-detail', $item->product->slug) }}" class="col-span-1 text-center py-3 bg-gray-50 text-gray-600 rounded-xl font-bold hover:bg-gray-100 transition-colors">
                                        Details
                                    </a>
                                    <form action="{{ route('cart.add') }}" method="POST" class="col-span-1">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $item->product_id }}">
                                        <button type="submit" class="w-full py-3 bg-primary text-white rounded-xl font-bold hover:bg-primary-dark transition-all transform hover:-translate-y-0.5 shadow-md">
                                            <i class="fas fa-cart-plus mr-1"></i> Add
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</x-guest-layout>
