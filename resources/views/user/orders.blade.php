<x-guest-layout>
    <!-- Page Header -->
    <section class="bg-gradient-to-br from-primary via-primary-dark to-primary text-white py-12 md:py-20 relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute inset-0" style="background-image: url('{{ asset('assets/images/about-hero.png') }}'); background-size: cover; background-position: center;"></div>
        </div>
        <div class="container mx-auto px-4 relative z-10 text-center">
            <span class="inline-block bg-secondary/20 text-secondary px-4 py-2 rounded-full text-sm font-semibold mb-3">Order History</span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold mb-4">My Orders</h1>
            <p class="text-lg md:text-xl text-gray-200 font-light max-w-2xl mx-auto">Track and manage your premium machinery purchases</p>
        </div>
    </section>

    <!-- Orders Section -->
    <section class="section-padding bg-gray-50 min-h-[600px]">
        <div class="container mx-auto px-4">
            @if(isset($orders) && $orders->count())
                <div class="grid grid-cols-1 gap-8 max-w-5xl mx-auto">
                    @foreach($orders as $order)
                        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-xl transition-all duration-500 transform hover:-translate-y-1" data-aos="fade-up">
                            <!-- Order Header -->
                            <div class="p-6 md:p-8 bg-gradient-to-r from-gray-50 to-white border-b border-gray-100">
                                <div class="flex flex-wrap justify-between items-center gap-6">
                                    <div class="flex items-center gap-4">
                                        <div class="w-14 h-14 bg-primary/10 rounded-2xl flex items-center justify-center text-primary">
                                            <i class="fas fa-box-open text-2xl"></i>
                                        </div>
                                        <div>
                                            <h3 class="text-xl font-bold text-primary">Order #{{ $order->razorpay_order_id ?? $order->id }}</h3>
                                            <p class="text-gray-500 text-sm font-medium">{{ $order->created_at->format('M d, Y • h:i A') }}</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-6">
                                        <div class="text-right">
                                            <p class="text-xs text-gray-400 uppercase tracking-widest font-bold mb-1">Status</p>
                                            <span class="px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider
                                                @if($order->status == 'completed') bg-green-100 text-green-700
                                                @elseif($order->status == 'pending') bg-yellow-100 text-yellow-700
                                                @else bg-red-100 text-red-700 @endif">
                                                {{ $order->status }}
                                            </span>
                                        </div>
                                        <div class="text-right border-l border-gray-100 pl-6">
                                            <p class="text-xs text-gray-400 uppercase tracking-widest font-bold mb-1">Total Amount</p>
                                            <span class="text-3xl font-black text-secondary">₹{{ number_format($order->total_amount, 2) }}</span>
                                        </div>
                                        <a href="{{ route('invoice.download', $order->id) }}" 
                                           class="ml-4 px-4 py-2 bg-[#F67325] hover:bg-[#D65F14] text-white rounded-lg font-semibold text-sm transition-all shadow-md hover:shadow-lg flex items-center gap-2">
                                            <i class="fas fa-file-pdf"></i>
                                            <span>Invoice</span>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- Tracking Stepper -->
                            <div class="px-6 md:px-8 py-8 bg-white border-b border-gray-100">
                                <div class="relative">
                                    <div class="absolute top-5 left-0 w-full h-1 bg-gray-100 rounded-full"></div>
                                    <div class="absolute top-5 left-0 h-1 bg-secondary rounded-full transition-all duration-1000" 
                                        style="width: {{ 
                                            $order->shipping_status == 'delivered' ? '100%' : (
                                            $order->shipping_status == 'out_for_delivery' ? '75%' : (
                                            $order->shipping_status == 'shipped' ? '50%' : (
                                            $order->shipping_status == 'processing' ? '25%' : '0%')))
                                        }}"></div>
                                    
                                    <div class="relative flex justify-between">
                                        <!-- Step 1: Placed -->
                                        <div class="flex flex-col items-center">
                                            <div class="w-10 h-10 rounded-full bg-secondary text-white flex items-center justify-center z-10 shadow-lg ring-4 ring-white">
                                                <i class="fas fa-clipboard-check"></i>
                                            </div>
                                            <span class="mt-2 text-[10px] md:text-xs font-bold text-primary uppercase tracking-tighter">Placed</span>
                                        </div>
                                        
                                        <!-- Step 2: Processing -->
                                        <div class="flex flex-col items-center">
                                            <div class="w-10 h-10 rounded-full {{ in_array($order->shipping_status, ['processing', 'shipped', 'out_for_delivery', 'delivered']) ? 'bg-secondary text-white' : 'bg-gray-200 text-gray-500' }} flex items-center justify-center z-10 shadow-lg ring-4 ring-white transition-colors duration-500">
                                                <i class="fas fa-cog {{ in_array($order->shipping_status, ['processing']) ? 'fa-spin' : '' }}"></i>
                                            </div>
                                            <span class="mt-2 text-[10px] md:text-xs font-bold {{ in_array($order->shipping_status, ['processing', 'shipped', 'out_for_delivery', 'delivered']) ? 'text-primary' : 'text-gray-400' }} uppercase tracking-tighter">Processing</span>
                                        </div>

                                        <!-- Step 3: Shipped -->
                                        <div class="flex flex-col items-center">
                                            <div class="w-10 h-10 rounded-full {{ in_array($order->shipping_status, ['shipped', 'out_for_delivery', 'delivered']) ? 'bg-secondary text-white' : 'bg-gray-200 text-gray-500' }} flex items-center justify-center z-10 shadow-lg ring-4 ring-white transition-colors duration-500">
                                                <i class="fas fa-shipping-fast"></i>
                                            </div>
                                            <span class="mt-2 text-[10px] md:text-xs font-bold {{ in_array($order->shipping_status, ['shipped', 'out_for_delivery', 'delivered']) ? 'text-primary' : 'text-gray-400' }} uppercase tracking-tighter">Shipped</span>
                                        </div>

                                        <!-- Step 4: Out for Delivery -->
                                        <div class="flex flex-col items-center">
                                            <div class="w-10 h-10 rounded-full {{ in_array($order->shipping_status, ['out_for_delivery', 'delivered']) ? 'bg-secondary text-white' : 'bg-gray-200 text-gray-500' }} flex items-center justify-center z-10 shadow-lg ring-4 ring-white transition-colors duration-500">
                                                <i class="fas fa-motorcycle"></i>
                                            </div>
                                            <span class="mt-2 text-[10px] md:text-xs font-bold {{ in_array($order->shipping_status, ['out_for_delivery', 'delivered']) ? 'text-primary' : 'text-gray-400' }} uppercase tracking-tighter">Out for Delivery</span>
                                        </div>

                                        <!-- Step 5: Delivered -->
                                        <div class="flex flex-col items-center">
                                            <div class="w-10 h-10 rounded-full {{ $order->shipping_status == 'delivered' ? 'bg-green-500 text-white' : 'bg-gray-200 text-gray-500' }} flex items-center justify-center z-10 shadow-lg ring-4 ring-white transition-colors duration-500">
                                                <i class="fas fa-check-double"></i>
                                            </div>
                                            <span class="mt-2 text-[10px] md:text-xs font-bold {{ $order->shipping_status == 'delivered' ? 'text-green-600' : 'text-gray-400' }} uppercase tracking-tighter">Delivered</span>
                                        </div>
                                    </div>
                                    
                                    @if($order->current_location)
                                    <div class="mt-6 p-4 bg-orange-50 rounded-2xl border border-orange-100 flex items-center gap-3">
                                        <div class="w-8 h-8 bg-orange-200 rounded-full flex items-center justify-center text-orange-600">
                                            <i class="fas fa-map-marker-alt"></i>
                                        </div>
                                        <div>
                                            <p class="text-[10px] text-orange-600 font-bold uppercase tracking-widest leading-none mb-1">Live Tracking</p>
                                            <p class="text-sm font-bold text-primary">{{ $order->current_location }}</p>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Order Items -->
                            <div class="p-6 md:p-8 space-y-6">
                                <h4 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-4">Items in Order</h4>
                                @foreach($order->items as $item)
                                    <div class="flex items-center gap-6 p-4 rounded-2xl hover:bg-gray-50 transition-colors border border-transparent hover:border-gray-100 group">
                                        <div class="w-20 h-20 bg-white rounded-xl p-2 flex-shrink-0 shadow-sm border border-gray-100 overflow-hidden group-hover:scale-105 transition-transform">
                                            <img src="{{ str_starts_with($item->product->image, 'products/') ? Storage::url($item->product->image) : asset('assets/images/' . $item->product->image) }}" 
                                                 alt="{{ $item->product->title }}" class="w-full h-full object-contain">
                                        </div>
                                        <div class="flex-grow">
                                            <h4 class="text-lg font-bold text-primary group-hover:text-secondary transition-colors">{{ $item->product->title }}</h4>
                                            <div class="flex items-center gap-3 text-sm text-gray-500 mt-1">
                                                <span class="bg-gray-100 px-2 py-0.5 rounded font-bold">Qty: {{ $item->quantity }}</span>
                                                <span class="text-gray-300">•</span>
                                                <span class="font-medium text-primary">₹{{ number_format($item->price, 2) }} per unit</span>
                                            </div>
                                        </div>
                                        <div class="text-right hidden md:block">
                                            <span class="text-lg font-bold text-primary">₹{{ number_format($item->price * $item->quantity, 2) }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Footer Details -->
                            @if($order->billing_address)
                                <div class="px-6 md:px-8 py-4 bg-gray-50 flex items-center gap-3 text-sm text-gray-600">
                                    <i class="fas fa-map-marker-alt text-secondary"></i>
                                    <span class="font-medium">Delivery to:</span>
                                    <span class="text-gray-500">{{ $order->billing_address }}</span>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-white rounded-3xl p-16 text-center shadow-sm border border-gray-100 max-w-2xl mx-auto" data-aos="zoom-in">
                    <div class="w-24 h-24 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-8">
                        <i class="fas fa-box-open text-4xl text-gray-300"></i>
                    </div>
                    <h3 class="text-3xl font-bold text-primary mb-4">No orders found</h3>
                    <p class="text-gray-500 mb-10 text-lg">You haven't made any purchases yet. Your future orders will appear here.</p>
                    <a href="{{ route('products') }}" class="inline-flex items-center bg-primary hover:bg-primary-dark text-white px-10 py-5 rounded-2xl font-bold text-lg transition-all duration-300 shadow-xl hover:shadow-2xl transform hover:-translate-y-1">
                        Explore Our Products
                    </a>
                </div>
            @endif
        </div>
    </section>
</x-guest-layout>
