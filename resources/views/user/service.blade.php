<x-guest-layout>
     <!-- Page Header -->
    <section class="bg-gradient-to-br from-primary via-primary-dark to-primary text-white py-24 md:py-32 relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute inset-0" style="background-image: url('https://images.unsplash.com/photo-1581092160562-40aa08e78837?w=1920&h=1080&fit=crop'); background-size: cover; background-position: center;"></div>
        </div>
        <div class="container mx-auto px-4 relative z-10">
            <div class="max-w-3xl">
                <nav class="text-sm mb-6" aria-label="Breadcrumb">
                    <ol class="flex items-center space-x-2 text-gray-300">
                        <li><a href="{{ route('home') }}" class="hover:text-[#F67325] transition-colors">Home</a></li>
                        <li><span class="mx-2">/</span></li>
                        <li class="text-white">Service Department</li>
                    </ol>
                </nav>
                <span class="inline-block bg-[#F67325]/20 text-[#F67325] px-4 py-2 rounded-full text-sm font-semibold mb-6">Service & Support</span>
                <h1 class="text-5xl md:text-6xl font-extrabold mb-6 leading-tight">Service Department</h1>
            </div>
        </div>
    </section>

    <!-- Service & Support Introduction -->
    <section class="section-padding bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                <div class="text-center animate-on-scroll">
                    <h2 class="text-4xl md:text-5xl font-extrabold text-primary mb-6">Service & Support</h2>
                    <p class="text-gray-600 text-lg leading-relaxed max-w-3xl mx-auto">
                        At VERTEX, we believe that delivering a great machine is just the beginning. Our commitment continues long after installation, with dependable service and support that keeps your operations running smoothly.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Service Offerings -->
    <section class="section-padding bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <div class="text-center mb-16 animate-on-scroll">
                    <span class="inline-block text-[#F67325] font-semibold text-sm uppercase tracking-wider mb-4">Our Service Offerings</span>
                    <h2 class="text-4xl md:text-5xl font-extrabold text-primary mb-6">Comprehensive Support Solutions</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <!-- Installation & Commissioning -->
                    <div class="bg-white p-8 rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 animate-on-scroll group border-l-4 border-[#F67325]">
                        <div class="w-16 h-16 bg-gradient-to-br from-[#F67325] to-[#FFA366] rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 shadow-lg">
                            <i class="fas fa-tools text-3xl text-white"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-primary mb-4">Installation & Commissioning</h3>
                        <p class="text-gray-600 leading-relaxed">
                            Our expert technicians ensure smooth setup and training to get your operations up and running efficiently.
                        </p>
                    </div>

                    <!-- Preventive Maintenance -->
                    <div class="bg-white p-8 rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 animate-on-scroll group border-l-4 border-[#173152]">
                        <div class="w-16 h-16 bg-gradient-to-br from-[#173152] to-[#192F51] rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 shadow-lg">
                            <i class="fas fa-wrench text-3xl text-white"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-primary mb-4">Preventive Maintenance</h3>
                        <p class="text-gray-600 leading-relaxed">
                            Regular health checks and servicing to ensure optimal machine performance and minimize downtime.
                        </p>
                    </div>

                    <!-- Breakdown Support -->
                    <div class="bg-white p-8 rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 animate-on-scroll group border-l-4 border-[#F67325]">
                        <div class="w-16 h-16 bg-gradient-to-br from-[#F67325] to-[#FFA366] rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 shadow-lg">
                            <i class="fas fa-headset text-3xl text-white"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-primary mb-4">Breakdown Support</h3>
                        <p class="text-gray-600 leading-relaxed">
                            Quick-response service team available to resolve issues and reduce disruption to your workflow.
                        </p>
                    </div>

                    <!-- Spare Parts Availability -->
                    <div class="bg-white p-8 rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 animate-on-scroll group border-l-4 border-[#173152]">
                        <div class="w-16 h-16 bg-gradient-to-br from-[#173152] to-[#192F51] rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 shadow-lg">
                            <i class="fas fa-cog text-3xl text-white"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-primary mb-4">Spare Parts Availability</h3>
                        <p class="text-gray-600 leading-relaxed">
                            Access to genuine, high-quality spare parts for reliable performance and extended equipment life.
                        </p>
                    </div>

                    <!-- Customer Assistance -->
                    <div class="bg-white p-8 rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 animate-on-scroll group border-l-4 border-[#F67325]">
                        <div class="w-16 h-16 bg-gradient-to-br from-[#F67325] to-[#FFA366] rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 shadow-lg">
                            <i class="fas fa-hands-helping text-3xl text-white"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-primary mb-4">Customer Assistance</h3>
                        <p class="text-gray-600 leading-relaxed">
                            Dedicated service helpline and email support for prompt response to queries and service requests.
                        </p>
                    </div>

                    <!-- Technical Training -->
                    <div class="bg-white p-8 rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 animate-on-scroll group border-l-4 border-[#173152]">
                        <div class="w-16 h-16 bg-gradient-to-br from-[#173152] to-[#192F51] rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 shadow-lg">
                            <i class="fas fa-graduation-cap text-3xl text-white"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-primary mb-4">Technical Training</h3>
                        <p class="text-gray-600 leading-relaxed">
                            Comprehensive training programs for your team to ensure optimal operation and maintenance of your machinery.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Need Assistance Section -->
    <section class="section-padding bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                <div class="bg-gradient-to-br from-primary via-primary-dark to-primary text-white p-10 md:p-16 rounded-2xl shadow-2xl animate-on-scroll">
                    <div class="text-center mb-10">
                        <h2 class="text-3xl md:text-4xl font-extrabold mb-6">Need Assistance?</h2>
                        <p class="text-xl text-gray-200 mb-8">Our service team is ready to help you with any queries or support requests.</p>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="bg-white/10 backdrop-blur-sm rounded-xl p-6 border border-white/20">
                            <div class="flex items-center mb-4">
                                <i class="fas fa-user-tie text-3xl text-[#F67325] mr-4"></i>
                                <div>
                                    <h3 class="text-xl font-bold mb-1">Service Contact</h3>
                                    <p class="text-gray-300 text-sm">Expert Support Team</p>
                                </div>
                            </div>
                            <div class="space-y-3">
                                <a href="https://wa.me/918128148645" target="_blank" class="flex items-center text-white hover:text-[#F67325] transition-colors">
                                    <i class="fas fa-phone w-5 mr-3"></i>
                                    <span class="font-semibold">+91 8128148645</span>
                                </a>
                                <a href="https://mail.google.com/mail/?view=cm&fs=1&to=hello.vertexenterprise@gmail.com" target="_blank" class="flex items-center text-white hover:text-[#F67325] transition-colors">
                                    <i class="fas fa-envelope w-5 mr-3"></i>
                                    <span class="font-semibold break-all">hello.vertexenterprise@gmail.com</span>
                                </a>
                            </div>
                        </div>
                        <div class="bg-white/10 backdrop-blur-sm rounded-xl p-6 border border-white/20">
                            <div class="flex items-center mb-4">
                                <i class="fas fa-map-marker-alt text-3xl text-[#F67325] mr-4"></i>
                                <div>
                                    <h3 class="text-xl font-bold mb-1">Service Location</h3>
                                    <p class="text-gray-300 text-sm">Visit Our Facility</p>
                                </div>
                            </div>
                            <p class="text-gray-200 leading-relaxed">
                                Sutex Bank College of Computer Applications & Science, Dilip Nagar, Amroli, Surat, Gujarat
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-guest-layout>
