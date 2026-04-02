<x-guest-layout>

    <!-- Page Header -->
    <section
        class="bg-gradient-to-br from-primary via-primary-dark to-primary text-white py-12 md:py-20 relative overflow-hidden">

        <!-- Background Image -->
        <div class="absolute inset-0 opacity-10">
            <div class="absolute inset-0"
                style="background-image: url('{{ !empty($header?->image) ? Storage::url($header->image) : asset('assets/images/about-hero.png') }}');
                    background-size: cover;
                    background-position: center;">
            </div>
        </div>

        <div class="container mx-auto px-4 relative z-10">
            <div class="max-w-3xl">

                @if (!empty($header?->sub_title))
                    <span
                        class="inline-block bg-secondary/20 text-secondary px-4 py-2 rounded-full text-sm font-semibold mb-2 md:mb-3">
                        {{ $header->sub_title }}
                    </span>
                @endif

                <h1
                    class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl xl:text-6xl font-extrabold mb-3 md:mb-4 leading-tight">
                    {{ $header->title ?? 'Our Products' }}
                </h1>

                @if (!empty($header?->description))
                    <p class="text-base sm:text-lg md:text-xl lg:text-2xl text-gray-200 font-light mt-2 md:mt-3">
                        {{ $activeCategoryLabel ? 'Showing products for ' . $activeCategoryLabel : $header->description }}
                    </p>
                @else
                    <p class="text-base sm:text-lg md:text-xl lg:text-2xl text-gray-200 font-light mt-2 md:mt-3">
                        {{ $activeCategoryLabel ? 'Showing products for ' . $activeCategoryLabel : 'High-quality food machinery for your production needs' }}
                    </p>
                @endif

            </div>
        </div>
    </section>


    <!-- Products Grid -->
    <section class="section-padding bg-gray-50">
        <div class="container mx-auto px-4">
            @if($activeCategoryLabel)
                <div class="mb-8 flex flex-wrap items-center gap-3">
                    <span class="inline-flex items-center rounded-full bg-orange-100 px-4 py-2 text-sm font-semibold text-secondary">
                        {{ $activeCategoryLabel }}
                    </span>
                    <a href="{{ route('products') }}" class="inline-flex items-center rounded-full border border-primary/20 bg-white px-4 py-2 text-sm font-semibold text-primary transition-all duration-300 hover:border-primary hover:bg-primary hover:text-white">
                        View All Products
                    </a>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
                @forelse($products as $product)
                    @php
                        $productImage = asset('assets/images/Product (1).jpg');

                        if (!empty($product->image)) {
                            $productImage = str_starts_with($product->image, 'products/') && Storage::disk('public')->exists($product->image)
                                ? Storage::url($product->image)
                                : asset('assets/images/' . basename($product->image));
                        }
                    @endphp
                    <a href="{{ route('product-detail', $product->slug) }}"
                        class="block bg-white rounded-lg shadow-md overflow-hidden animate-on-scroll group hover:shadow-xl hover:-translate-y-2.5 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-secondary focus:ring-offset-2">
                        <div class="relative h-64 bg-gray-100 overflow-hidden">
                            <!-- Diagonal Banner -->
                            <div
                                class="absolute top-0 left-0 z-10 bg-gray-200/90 backdrop-blur-sm px-4 py-2 transform -skew-x-12 -translate-x-2">
                                <span
                                    class="text-secondary font-bold text-xs uppercase tracking-wide">{{ Str::headline(Str::replace(['-', '_'], ' ', $product->title)) }}</span>
                            </div>
                            <!-- Product Image -->
                            @if ($product->image)
                                <img src="{{ $productImage }}"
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
                                {{ $product->description ?? 'High quality food processing machine' }}</p>
                            <span class="text-secondary font-semibold inline-flex items-center">
                                View Product
                                <i
                                    class="fas fa-arrow-right ml-2 text-sm transform group-hover:translate-x-1 transition-transform"></i>
                            </span>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full text-center py-12 text-gray-500">
                        <i class="fas fa-boxes text-6xl mb-4 opacity-50"></i>
                        <p class="text-xl">No products available at the moment.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    @if ($footer)
        <section class="section-padding bg-gradient-to-r from-[#173152] to-[#1a2d5a] text-white">
            <div class="container mx-auto px-4 text-center">

                {{-- Title --}}
                <h2 class="text-4xl font-bold mb-6">
                    {{ $footer->title }}
                </h2>

                {{-- Description --}}
                <p class="text-xl mb-8 text-gray-200">
                    {{ $footer->description }}
                </p>

                {{-- Single Button --}}
                @if (!empty($footer->links[0]))
                    <a href="{{ str_starts_with($footer->links[0]['url'], 'http') || str_starts_with($footer->links[0]['url'], 'tel:')
                        ? $footer->links[0]['url']
                        : route($footer->links[0]['url']) }}"
                        class="{{ $footer->links[0]['class'] }}">
                        {{ $footer->links[0]['title'] }}
                    </a>
                @endif

            </div>
        </section>
    @endif
</x-guest-layout>
