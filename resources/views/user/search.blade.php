<x-guest-layout>
    <!-- Page Header -->
    <section class="bg-gradient-to-br from-primary via-primary-dark to-primary text-white py-12 md:py-20 relative overflow-hidden">
        <div class="container mx-auto px-4 relative z-10">
            <div class="max-w-3xl">
                <span class="inline-block bg-secondary/20 text-secondary px-4 py-2 rounded-full text-sm font-semibold mb-4">
                    Search Results
                </span>
                <h1 class="text-3xl md:text-5xl font-extrabold mb-4">
                    Results for "{{ $query }}"
                </h1>
                <p class="text-lg text-gray-200 font-light">
                    Found {{ $products->count() }} products matching your search.
                </p>
            </div>
        </div>
    </section>

    <!-- Search Results Grid -->
    <section class="section-padding bg-gray-50 min-h-[400px]">
        <div class="container mx-auto px-4">
            @if($products->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
                    @foreach($products as $product)
                        <a href="{{ route('product-detail', $product->slug) }}" class="block bg-white rounded-lg shadow-md overflow-hidden group hover:shadow-xl hover-lift transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-secondary focus:ring-offset-2" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                            <div class="relative h-64 bg-gray-100 overflow-hidden">
                                <div class="absolute top-0 left-0 z-10 bg-gray-200/90 backdrop-blur-sm px-4 py-2 transform -skew-x-12 -translate-x-2">
                                    <span class="text-secondary font-bold text-xs uppercase tracking-wide">{{ Str::headline(Str::replace(['-', '_'], ' ', $product->title)) }}</span>
                                </div>
                                @if ($product->image)
                                    <img src="{{ str_starts_with($product->image, 'products/') ? Storage::url($product->image) : asset('assets/images/' . $product->image) }}"
                                        alt="{{ $product->title }}"
                                        class="w-full h-full object-contain p-4 group-hover:scale-105 transition-transform duration-500">
                                @endif
                            </div>
                            <div class="p-6">
                                <h3 class="text-xl md:text-2xl font-bold text-primary mb-2">{{ $product->title }}</h3>
                                @if($product->price)
                                    <div class="bg-green-100 text-green-800 px-4 py-2 rounded-lg font-bold text-lg mb-4 inline-block">
                                        ₹{{ number_format($product->price, 0) }}
                                    </div>
                                @endif
                                <p class="text-gray-600 text-sm mb-4">
                                    {{ Str::limit($product->description ?? 'High quality food processing machine', 100) }}
                                </p>
                                <span class="text-secondary font-semibold inline-flex items-center">
                                    View Product
                                    <i class="fas fa-arrow-right ml-2 text-sm transform group-hover:translate-x-1 transition-transform"></i>
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="text-center py-20 bg-white rounded-2xl shadow-sm border border-gray-100">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-search text-gray-400 text-4xl"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-800 mb-2">No products found</h2>
                    <p class="text-gray-500 mb-8 max-w-md mx-auto">We couldn't find any products matching your search. Try different keywords or browse our categories.</p>
                    <a href="{{ route('products') }}" class="inline-flex items-center bg-primary text-white px-8 py-3 rounded-xl font-bold hover:bg-primary-dark transition-all duration-300 shadow-lg hover:shadow-xl hover-lift">
                        <i class="fas fa-th-large mr-2"></i>
                        Browse All Products
                    </a>
                </div>
            @endif
        </div>
    </section>
</x-guest-layout>
