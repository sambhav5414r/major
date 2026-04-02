<x-guest-layout>
    <section class="bg-gradient-to-br from-primary via-primary-dark to-primary text-white py-24 md:py-32 relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute inset-0" style="background-image: url('{{ asset('assets/images/about-hero.png') }}'); background-size: cover; background-position: center;"></div>
        </div>
        <div class="container mx-auto px-4 relative z-10">
            <div class="max-w-4xl">
                <nav class="text-sm mb-6" aria-label="Breadcrumb">
                    <ol class="flex items-center space-x-2 text-gray-300">
                        <li><a href="{{ route('home') }}" class="hover:text-[#F67325] transition-colors">Home</a></li>
                        <li><span class="mx-2">/</span></li>
                        <li class="text-white">Warranty Check</li>
                    </ol>
                </nav>
                <span class="inline-block bg-[#F67325]/20 text-[#F67325] px-4 py-2 rounded-full text-sm font-semibold mb-6">Instant Warranty Status</span>
                <h1 class="text-4xl md:text-6xl font-extrabold mb-6 leading-tight">Check Your Product Warranty</h1>
                <p class="text-lg md:text-xl text-gray-200 max-w-3xl">
                    Enter the invoice number from your bill and the phone number used during purchase to instantly view your warranty status.
                </p>
            </div>
        </div>
    </section>

    <section class="section-padding bg-white">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-5 gap-8 items-start">
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-3xl shadow-xl border border-gray-100 p-8 sticky top-24">
                        <div class="flex items-center gap-4 mb-6">
                            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-[#F67325] to-[#FFA366] flex items-center justify-center shadow-lg">
                                <i class="fas fa-file-invoice text-white text-2xl"></i>
                            </div>
                            <div>
                                <h2 class="text-2xl font-extrabold text-primary">Warranty Checker</h2>
                                <p class="text-gray-500 text-sm">Instant lookup from invoice data</p>
                            </div>
                        </div>

                        <form action="{{ route('support.warranty.check') }}" method="POST" class="space-y-5">
                            @csrf
                            <div>
                                <label for="invoice_number" class="block text-sm font-semibold text-primary mb-2">Invoice Number</label>
                                <input
                                    id="invoice_number"
                                    name="invoice_number"
                                    type="text"
                                    value="{{ old('invoice_number') }}"
                                    placeholder="Example: INV-000123"
                                    class="w-full rounded-xl border border-gray-200 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#F67325]/30 focus:border-[#F67325] transition-all"
                                >
                                @error('invoice_number')
                                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="contact_number" class="block text-sm font-semibold text-primary mb-2">Phone Number</label>
                                <input
                                    id="contact_number"
                                    name="contact_number"
                                    type="text"
                                    value="{{ old('contact_number') }}"
                                    placeholder="Enter purchase mobile number"
                                    class="w-full rounded-xl border border-gray-200 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#F67325]/30 focus:border-[#F67325] transition-all"
                                >
                                @error('contact_number')
                                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            <button
                                type="submit"
                                class="w-full bg-[#F67325] hover:bg-[#D65F14] text-white font-bold py-4 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300"
                            >
                                Check Warranty
                            </button>
                        </form>

                        <div class="mt-8 rounded-2xl bg-gray-50 border border-gray-100 p-5">
                            <h3 class="text-lg font-bold text-primary mb-3">How it works</h3>
                            <ul class="space-y-3 text-sm text-gray-600">
                                <li class="flex items-start gap-3">
                                    <i class="fas fa-check-circle text-[#F67325] mt-0.5"></i>
                                    <span>Use the invoice number printed on your bill or PDF invoice.</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <i class="fas fa-check-circle text-[#F67325] mt-0.5"></i>
                                    <span>Enter the same mobile number used at checkout.</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <i class="fas fa-check-circle text-[#F67325] mt-0.5"></i>
                                    <span>The page will instantly show warranty status for each product in that invoice.</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-3">
                    @if($warrantyLookup)
                        <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
                            <div class="bg-gradient-to-r from-primary to-primary-dark p-8 text-white">
                                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                                    <div>
                                        <p class="text-white/70 text-sm uppercase tracking-[0.25em] mb-2">Warranty Result</p>
                                        <h2 class="text-3xl font-extrabold">{{ $warrantyLookup['invoice_number'] }}</h2>
                                        <p class="text-white/80 mt-2">Purchased on {{ $warrantyLookup['purchase_date']->format('d M Y') }}</p>
                                    </div>
                                    <span class="inline-flex items-center px-5 py-2.5 rounded-full font-bold text-sm {{ $warrantyLookup['status_class'] }}">
                                        {{ $warrantyLookup['status'] }}
                                    </span>
                                </div>
                            </div>

                            <div class="p-8">
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
                                    <div class="bg-gray-50 rounded-2xl p-5 border border-gray-100">
                                        <p class="text-xs uppercase tracking-[0.2em] text-gray-400 mb-2">Invoice</p>
                                        <p class="text-lg font-bold text-primary">{{ $warrantyLookup['invoice_number'] }}</p>
                                    </div>
                                    <div class="bg-gray-50 rounded-2xl p-5 border border-gray-100">
                                        <p class="text-xs uppercase tracking-[0.2em] text-gray-400 mb-2">Contact</p>
                                        <p class="text-lg font-bold text-primary">{{ $warrantyLookup['contact_number'] }}</p>
                                    </div>
                                    <div class="bg-gray-50 rounded-2xl p-5 border border-gray-100">
                                        <p class="text-xs uppercase tracking-[0.2em] text-gray-400 mb-2">Valid Until</p>
                                        <p class="text-lg font-bold text-primary">{{ optional($warrantyLookup['valid_until'])->format('d M Y') }}</p>
                                    </div>
                                </div>

                                <div class="space-y-5">
                                    @foreach($warrantyLookup['items'] as $item)
                                        <div class="border border-gray-100 rounded-2xl p-6 bg-gradient-to-br from-white to-gray-50">
                                            <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
                                                <div>
                                                    <h3 class="text-xl font-bold text-primary">{{ $item['title'] }}</h3>
                                                    <p class="text-gray-500 mt-1">Quantity: {{ $item['quantity'] }}</p>
                                                </div>
                                                <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-bold {{ $item['is_active'] ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600' }}">
                                                    {{ $item['is_active'] ? 'Under Warranty' : 'Warranty Expired' }}
                                                </span>
                                            </div>

                                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">
                                                <div class="bg-white rounded-xl border border-gray-100 p-4">
                                                    <p class="text-xs uppercase tracking-[0.2em] text-gray-400 mb-2">Warranty Period</p>
                                                    <p class="text-lg font-bold text-primary">{{ $item['warranty_months'] }} Months</p>
                                                </div>
                                                <div class="bg-white rounded-xl border border-gray-100 p-4">
                                                    <p class="text-xs uppercase tracking-[0.2em] text-gray-400 mb-2">Purchase Date</p>
                                                    <p class="text-lg font-bold text-primary">{{ $item['purchase_date']->format('d M Y') }}</p>
                                                </div>
                                                <div class="bg-white rounded-xl border border-gray-100 p-4">
                                                    <p class="text-xs uppercase tracking-[0.2em] text-gray-400 mb-2">Expiry Date</p>
                                                    <p class="text-lg font-bold text-primary">{{ $item['expiry_date']->format('d M Y') }}</p>
                                                </div>
                                            </div>

                                            <div class="mt-5 text-sm {{ $item['is_active'] ? 'text-green-600' : 'text-red-500' }}">
                                                @if($item['is_active'])
                                                    Warranty active.
                                                    {{ $item['days_left'] > 0 ? $item['days_left'].' days remaining.' : 'Valid through today.' }}
                                                @else
                                                    Warranty expired on {{ $item['expiry_date']->format('d M Y') }}.
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="bg-gradient-to-br from-gray-50 to-white rounded-3xl border border-gray-100 p-10 shadow-sm">
                            <div class="w-20 h-20 rounded-2xl bg-primary/10 flex items-center justify-center text-primary mb-6">
                                <i class="fas fa-shield-alt text-4xl"></i>
                            </div>
                            <h2 class="text-3xl font-extrabold text-primary mb-4">Check warranty from your invoice</h2>
                            <p class="text-gray-600 text-lg leading-relaxed mb-8">
                                This page verifies product warranty directly from your purchase record. Use your invoice number and mobile number to get the current warranty response instantly.
                            </p>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="bg-white rounded-2xl border border-gray-100 p-6">
                                    <h3 class="text-xl font-bold text-primary mb-3">What you will see</h3>
                                    <ul class="space-y-3 text-gray-600">
                                        <li class="flex items-start gap-3">
                                            <i class="fas fa-angle-right text-[#F67325] mt-1"></i>
                                            <span>Invoice-based verification</span>
                                        </li>
                                        <li class="flex items-start gap-3">
                                            <i class="fas fa-angle-right text-[#F67325] mt-1"></i>
                                            <span>Product-wise warranty status</span>
                                        </li>
                                        <li class="flex items-start gap-3">
                                            <i class="fas fa-angle-right text-[#F67325] mt-1"></i>
                                            <span>Warranty expiry date</span>
                                        </li>
                                    </ul>
                                </div>

                                <div class="bg-white rounded-2xl border border-gray-100 p-6">
                                    <h3 class="text-xl font-bold text-primary mb-3">Need help?</h3>
                                    <p class="text-gray-600 mb-4">
                                        If the invoice number is not matching, contact our support team with your bill copy.
                                    </p>
                                    <div class="space-y-3 text-gray-700">
                                        <a href="https://wa.me/918128148645" target="_blank" class="flex items-center gap-3 hover:text-[#F67325] transition-colors">
                                            <i class="fab fa-whatsapp text-green-500 text-xl"></i>
                                            <span>+91 8128148645</span>
                                        </a>
                                        <a href="https://mail.google.com/mail/?view=cm&fs=1&to=hello.vertexenterprise@gmail.com" target="_blank" class="flex items-center gap-3 hover:text-[#F67325] transition-colors">
                                            <i class="fas fa-envelope text-[#F67325] text-xl"></i>
                                            <span>hello.vertexenterprise@gmail.com</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="max-w-5xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-8">
                <div class="bg-white p-10 rounded-2xl shadow-xl border-l-4 border-[#F67325]">
                    <div class="w-16 h-16 bg-gradient-to-br from-[#F67325] to-[#FFA366] rounded-2xl flex items-center justify-center mb-6 shadow-lg">
                        <i class="fas fa-shield-alt text-3xl text-white"></i>
                    </div>
                    <h2 class="text-3xl font-extrabold text-primary mb-6">Warranty Coverage</h2>
                    <ul class="space-y-4 text-gray-600 text-lg">
                        <li class="flex items-start"><i class="fas fa-check-circle text-[#F67325] mr-3 mt-1"></i><span>Manufacturing defects</span></li>
                        <li class="flex items-start"><i class="fas fa-check-circle text-[#F67325] mr-3 mt-1"></i><span>Mechanical or electrical failure under normal use</span></li>
                        <li class="flex items-start"><i class="fas fa-check-circle text-[#F67325] mr-3 mt-1"></i><span>Workmanship issues during valid warranty period</span></li>
                    </ul>
                </div>

                <div class="bg-white p-10 rounded-2xl shadow-xl border-l-4 border-[#173152]">
                    <div class="w-16 h-16 bg-gradient-to-br from-[#173152] to-[#192F51] rounded-2xl flex items-center justify-center mb-6 shadow-lg">
                        <i class="fas fa-exclamation-triangle text-3xl text-white"></i>
                    </div>
                    <h2 class="text-3xl font-extrabold text-primary mb-6">Not Covered</h2>
                    <ul class="space-y-4 text-gray-600 text-lg">
                        <li class="flex items-start"><i class="fas fa-times-circle text-red-500 mr-3 mt-1"></i><span>Damage from misuse or accidents</span></li>
                        <li class="flex items-start"><i class="fas fa-times-circle text-red-500 mr-3 mt-1"></i><span>Consumable wear and tear</span></li>
                        <li class="flex items-start"><i class="fas fa-times-circle text-red-500 mr-3 mt-1"></i><span>Unauthorized repairs or modifications</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
</x-guest-layout>
