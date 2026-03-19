<x-guest-layout>
     <!-- Page Header -->
    <section class="bg-gradient-to-br from-primary via-primary-dark to-primary text-white py-24 md:py-32 relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute inset-0" style="background-image: url('https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=1920&h=1080&fit=crop'); background-size: cover; background-position: center;"></div>
        </div>
        <div class="container mx-auto px-4 relative z-10">
            <div class="max-w-3xl">
                <nav class="text-sm mb-6" aria-label="Breadcrumb">
                    <ol class="flex items-center space-x-2 text-gray-300">
                        <li><a href="{{ route('home') }}" class="hover:text-[#F67325] transition-colors">Home</a></li>
                        <li><span class="mx-2">/</span></li>
                        <li class="text-white">Warranty</li>
                    </ol>
                </nav>
                <span class="inline-block bg-[#F67325]/20 text-[#F67325] px-4 py-2 rounded-full text-sm font-semibold mb-6">Equipment Warranty</span>
                <h1 class="text-5xl md:text-6xl font-extrabold mb-6 leading-tight">Warranty</h1>
            </div>
        </div>
    </section>

    <!-- Warranty Introduction -->
    <section class="section-padding bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                <div class="text-center animate-on-scroll">
                    <h2 class="text-4xl md:text-5xl font-extrabold text-primary mb-6">Equipment Warranty</h2>
                    <p class="text-gray-600 text-lg leading-relaxed max-w-3xl mx-auto">
                        At VERTEX, we stand firmly behind the performance and durability of every machine we manufacture. Our equipment undergoes rigorous quality checks to ensure it meets the highest standards of efficiency, hygiene, and safety.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Warranty Coverage -->
    <section class="section-padding bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Warranty Coverage -->
                    <div class="bg-white p-10 rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 animate-on-scroll border-l-4 border-[#F67325]">
                        <div class="w-20 h-20 bg-gradient-to-br from-[#F67325] to-[#FFA366] rounded-2xl flex items-center justify-center mb-6 shadow-lg">
                            <i class="fas fa-shield-alt text-4xl text-white"></i>
                        </div>
                        <h2 class="text-3xl md:text-4xl font-extrabold text-primary mb-6">Warranty Coverage</h2>
                        <p class="text-gray-600 mb-6 text-lg leading-relaxed">
                            All VERTEX machines come with a standard <strong class="text-primary">1-year warranty</strong> (unless otherwise specified) covering:
                        </p>
                        <ul class="space-y-4">
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-[#F67325] text-xl mr-3 mt-1 flex-shrink-0"></i>
                                <span class="text-gray-600 text-lg">Manufacturing defects</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-[#F67325] text-xl mr-3 mt-1 flex-shrink-0"></i>
                                <span class="text-gray-600 text-lg">Mechanical or electrical component failures under normal use</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-[#F67325] text-xl mr-3 mt-1 flex-shrink-0"></i>
                                <span class="text-gray-600 text-lg">Workmanship issues</span>
                            </li>
                        </ul>
                    </div>

                    <!-- What's Not Covered -->
                    <div class="bg-white p-10 rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 animate-on-scroll border-l-4 border-[#173152]">
                        <div class="w-20 h-20 bg-gradient-to-br from-[#173152] to-[#192F51] rounded-2xl flex items-center justify-center mb-6 shadow-lg">
                            <i class="fas fa-exclamation-triangle text-4xl text-white"></i>
                        </div>
                        <h2 class="text-3xl md:text-4xl font-extrabold text-primary mb-6">What's Not Covered</h2>
                        <p class="text-gray-600 mb-6 text-lg leading-relaxed">
                            Our warranty does not cover:
                        </p>
                        <ul class="space-y-4">
                            <li class="flex items-start">
                                <i class="fas fa-times-circle text-red-500 text-xl mr-3 mt-1 flex-shrink-0"></i>
                                <span class="text-gray-600 text-lg">Damage due to misuse, accidents, or improper installation</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-times-circle text-red-500 text-xl mr-3 mt-1 flex-shrink-0"></i>
                                <span class="text-gray-600 text-lg">Wear and tear of consumables (e.g., belts, gaskets)</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-times-circle text-red-500 text-xl mr-3 mt-1 flex-shrink-0"></i>
                                <span class="text-gray-600 text-lg">Unauthorized modifications or repairs</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-times-circle text-red-500 text-xl mr-3 mt-1 flex-shrink-0"></i>
                                <span class="text-gray-600 text-lg">Operation outside recommended guidelines</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How to Claim Warranty -->
    <section class="section-padding bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                <div class="text-center mb-16 animate-on-scroll">
                    <span class="inline-block text-[#F67325] font-semibold text-sm uppercase tracking-wider mb-4">Warranty Claims</span>
                    <h2 class="text-4xl md:text-5xl font-extrabold text-primary mb-6">How to Claim Warranty</h2>
                </div>

                <div class="bg-gradient-to-br from-gray-50 to-white p-10 rounded-2xl shadow-xl animate-on-scroll">
                    <div class="space-y-6">
                        <div class="flex items-start">
                            <div class="w-12 h-12 bg-gradient-to-br from-[#F67325] to-[#FFA366] rounded-xl flex items-center justify-center mr-6 flex-shrink-0 shadow-lg">
                                <span class="text-white font-bold text-xl">1</span>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-primary mb-2">Contact Our Support Team</h3>
                                <p class="text-gray-600 leading-relaxed">
                                    Reach out to us at <a href="mailto:hello.vertexenterprise@gmail.com" class="text-[#F67325] hover:underline font-semibold">hello.vertexenterprise@gmail.com</a> or call us at <a href="tel:+919016149709" class="text-[#F67325] hover:underline font-semibold">+91 9016149709</a>
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="w-12 h-12 bg-gradient-to-br from-[#173152] to-[#192F51] rounded-xl flex items-center justify-center mr-6 flex-shrink-0 shadow-lg">
                                <span class="text-white font-bold text-xl">2</span>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-primary mb-2">Provide Machine Details</h3>
                                <p class="text-gray-600 leading-relaxed">
                                    Share the machine's serial number and detailed description of the issue you're experiencing
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="w-12 h-12 bg-gradient-to-br from-[#F67325] to-[#FFA366] rounded-xl flex items-center justify-center mr-6 flex-shrink-0 shadow-lg">
                                <span class="text-white font-bold text-xl">3</span>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-primary mb-2">Inspection & Resolution</h3>
                                <p class="text-gray-600 leading-relaxed">
                                    Our service team will guide you through the inspection process and work towards a prompt resolution
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Extended Support -->
    <section class="section-padding bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                <div class="bg-gradient-to-br from-primary via-primary-dark to-primary text-white p-10 md:p-16 rounded-2xl shadow-2xl animate-on-scroll text-center">
                    <div class="w-20 h-20 bg-gradient-to-br from-[#F67325] to-[#FFA366] rounded-2xl flex items-center justify-center mx-auto mb-8 shadow-lg">
                        <i class="fas fa-handshake text-4xl text-white"></i>
                    </div>
                    <h2 class="text-3xl md:text-4xl font-extrabold mb-6">Extended Support</h2>
                    <p class="text-xl text-gray-200 mb-8 leading-relaxed max-w-2xl mx-auto">
                        Even after the warranty period, we're here to help with maintenance, genuine spare parts, and expert technical assistance.
                    </p>
                    <div class="bg-white/10 backdrop-blur-sm rounded-xl p-6 border border-white/20 max-w-2xl mx-auto">
                        <p class="text-2xl font-bold mb-2">Reliable Machines. Backed by Responsible Service.</p>
                        <p class="text-lg text-gray-200">That's the VERTEX Promise.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-guest-layout>
