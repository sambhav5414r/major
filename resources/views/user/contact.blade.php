<x-guest-layout>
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

                {{-- Sub Title --}}
                <span
                    class="inline-block bg-secondary/20 text-secondary px-4 py-2 rounded-full text-sm font-semibold mb-2 md:mb-3">
                    {{ $header?->sub_title ?? 'Get In Touch' }}
                </span>

                {{-- Title --}}
                <h1
                    class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl xl:text-6xl font-extrabold mb-3 md:mb-4 leading-tight">
                    {{ $header?->title ?? 'Contact Us' }}
                </h1>

                {{-- Description --}}
                <p class="text-base sm:text-lg md:text-xl lg:text-2xl text-gray-200 font-light mt-2 md:mt-3">
                    {{ $header?->description ?? 'Get in touch with us for inquiries, quotes, or support' }}
                </p>

            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="section-padding bg-gradient-to-br from-gray-50 via-white to-gray-50 relative overflow-hidden">
        <!-- Decorative Background Elements -->
        <div
            class="absolute top-0 right-0 w-96 h-96 bg-[#F67325]/5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2">
        </div>
        <div
            class="absolute bottom-0 left-0 w-96 h-96 bg-[#173152]/5 rounded-full blur-3xl translate-y-1/2 -translate-x-1/2">
        </div>

        <div class="container mx-auto px-4 relative z-10">
            <!-- Section Header -->
            <div class="text-center mb-16" data-aos="fade-up">
                <span class="inline-block text-[#F67325] font-semibold text-sm uppercase tracking-wider mb-4">Get In
                    Touch</span>
                <h2 class="text-4xl md:text-5xl font-extrabold text-[#173152] mb-6">Let's Start a Conversation</h2>
                <p class="text-gray-600 text-lg max-w-2xl mx-auto">Have questions? We'd love to hear from you. Send us a
                    message and we'll respond as soon as possible.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12">
                <!-- Contact Form -->
                <div data-aos="fade-right">
                    <div
                        class="bg-white rounded-2xl shadow-xl p-8 md:p-10 border border-gray-100 hover:shadow-2xl transition-all duration-300">
                        <div class="flex items-center mb-8">
                            <div
                                class="w-12 h-12 bg-gradient-to-br from-[#F67325] to-[#FFA366] rounded-xl flex items-center justify-center mr-4">
                                <i class="fas fa-paper-plane text-white text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-2xl md:text-3xl font-extrabold text-[#173152]">Send Us a Message</h3>
                                <p class="text-gray-500 text-sm mt-1">Fill out the form below</p>
                            </div>
                        </div>

                        @if ($errors->any())
                            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl mb-6 space-y-1">
                                <div class="font-semibold">Please fix the following errors:</div>
                                <ul class="list-disc list-inside text-sm">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('contact.store') }}" id="contactForm" class="space-y-6">
                            @csrf
                            <div class="relative mb-6">
                                <label for="name"
                                    class="flex items-center font-semibold text-[#173152] mb-2 text-sm uppercase tracking-wide">
                                    <i class="fas fa-user text-[#F67325] mr-2"></i>Full Name *
                                </label>
                                <input type="text" id="name" name="name" value="{{ old('name') }}" required
                                    class="w-full px-4 py-3.5 border-2 border-gray-200 rounded-xl bg-gray-50 text-[#173152] text-base transition-all duration-300 focus:outline-none focus:border-[#F67325] focus:bg-white focus:shadow-[0_0_0_4px_rgba(246,115,37,0.1)] focus:-translate-y-0.5 placeholder:text-gray-400 @error('name') border-red-400 bg-red-50 @enderror"
                                    placeholder="John Doe">
                                <x-input-error :messages="$errors->get('name')" class="mt-1 text-xs" />
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="relative mb-6">
                                    <label for="email"
                                        class="flex items-center font-semibold text-[#173152] mb-2 text-sm uppercase tracking-wide">
                                        <i class="fas fa-envelope text-[#F67325] mr-2"></i>Email Address *
                                    </label>
                                    <input type="email" id="email" name="email" value="{{ old('email') }}" required
                                        class="w-full px-4 py-3.5 border-2 border-gray-200 rounded-xl bg-gray-50 text-[#173152] text-base transition-all duration-300 focus:outline-none focus:border-[#F67325] focus:bg-white focus:shadow-[0_0_0_4px_rgba(246,115,37,0.1)] focus:-translate-y-0.5 placeholder:text-gray-400 @error('email') border-red-400 bg-red-50 @enderror"
                                        placeholder="john@example.com">
                                    <x-input-error :messages="$errors->get('email')" class="mt-1 text-xs" />
                                </div>

                                <div class="relative mb-6">
                                    <label for="phone"
                                        class="flex items-center font-semibold text-[#173152] mb-2 text-sm uppercase tracking-wide">
                                        <i class="fas fa-phone text-[#F67325] mr-2"></i>Phone Number *
                                    </label>
                                    <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" required
                                        class="w-full px-4 py-3.5 border-2 border-gray-200 rounded-xl bg-gray-50 text-[#173152] text-base transition-all duration-300 focus:outline-none focus:border-[#F67325] focus:bg-white focus:shadow-[0_0_0_4px_rgba(246,115,37,0.1)] focus:-translate-y-0.5 placeholder:text-gray-400 @error('phone') border-red-400 bg-red-50 @enderror"
                                        placeholder="+91 9876543210">
                                    <x-input-error :messages="$errors->get('phone')" class="mt-1 text-xs" />
                                </div>
                            </div>

                            <div class="relative mb-6">
                                <label for="subject"
                                    class="flex items-center font-semibold text-[#173152] mb-2 text-sm uppercase tracking-wide">
                                    <i class="fas fa-tag text-[#F67325] mr-2"></i>Subject
                                </label>
                                <input type="text" id="subject" name="subject" value="{{ old('subject') }}"
                                    class="w-full px-4 py-3.5 border-2 border-gray-200 rounded-xl bg-gray-50 text-[#173152] text-base transition-all duration-300 focus:outline-none focus:border-[#F67325] focus:bg-white focus:shadow-[0_0_0_4px_rgba(246,115,37,0.1)] focus:-translate-y-0.5 placeholder:text-gray-400 @error('subject') border-red-400 bg-red-50 @enderror"
                                    placeholder="What is this regarding?">
                                <x-input-error :messages="$errors->get('subject')" class="mt-1 text-xs" />
                            </div>

                            <div class="relative mb-6">
                                <label for="message"
                                    class="flex items-center font-semibold text-[#173152] mb-2 text-sm uppercase tracking-wide">
                                    <i class="fas fa-comment-alt text-[#F67325] mr-2"></i>Message *
                                </label>
                                <textarea id="message" name="message" required rows="6" {{ old('message') ? 'value=' . old('message') : '' }}
                                    class="w-full px-4 py-3.5 border-2 border-gray-200 rounded-xl bg-gray-50 text-[#173152] text-base transition-all duration-300 focus:outline-none focus:border-[#F67325] focus:bg-white focus:shadow-[0_0_0_4px_rgba(246,115,37,0.1)] focus:-translate-y-0.5 placeholder:text-gray-400 resize-y min-h-[150px] leading-relaxed @error('message') border-red-400 bg-red-50 @enderror"
                                    placeholder="Tell us about your requirements...">{{ old('message') }}</textarea>
                                <x-input-error :messages="$errors->get('message')" class="mt-1 text-xs" />
                            </div>

                            <button type="submit"
                                class="w-full bg-[#F67325] hover:bg-[#D65F14] text-white py-3.5 px-8 rounded-lg font-semibold text-lg shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300 flex items-center justify-center group pulse-primary">
                                <span>Send Message</span>
                                <i
                                    class="fas fa-arrow-right ml-3 transform group-hover:translate-x-1 transition-transform"></i>
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Contact Information -->
                <div class="space-y-6" data-aos="fade-left">
                    <!-- Contact Info Cards -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-6 mb-6">
                        <!-- Address Card -->
                        <div
                            class="relative bg-white rounded-2xl shadow-lg p-6 border border-gray-100 hover:shadow-2xl transition-all duration-300 group hover-lift overflow-hidden">
                            <div
                                class="absolute inset-0 bg-gradient-to-br from-[#F67325]/3 to-[#173152]/3 opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-0">
                            </div>
                            <div class="flex items-start relative z-10">
                                <div
                                    class="w-16 h-16 bg-gradient-to-br from-[#F67325] to-[#FFA366] rounded-2xl flex items-center justify-center flex-shrink-0 mr-4 group-hover:scale-110 transition-transform duration-300 shadow-lg">
                                    <i class="fas fa-map-marker-alt text-2xl text-white"></i>
                                </div>
                                <div class="flex-1">
                                    <h3
                                        class="text-xl font-bold text-[#173152] mb-3 group-hover:text-[#F67325] transition-colors duration-300">
                                        Our Location</h3>
                                    <a href="https://www.google.com/maps/dir/?api=1&destination=Sutex+Bank+College+of+Computer+Applications+and+Science,Dilip+Nagar,Amroli,Surat,Gujarat" target="_blank" class="text-gray-600 hover:text-[#F67325] transition-colors duration-300 text-sm">
                                        Sutex Bank College of Computer Applications & Science,<br>
                                        Dilip Nagar, Amroli,<br>
                                        Surat,<br>
                                        Gujarat
                                        <span class="text-[#F67325] text-xs block mt-1"><i class="fas fa-directions mr-1"></i>Get Directions</span>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Phone Card -->
                        <div
                            class="relative bg-white rounded-2xl shadow-lg p-6 border border-gray-100 hover:shadow-2xl transition-all duration-300 group hover-lift overflow-hidden">
                            <div
                                class="absolute inset-0 bg-gradient-to-br from-[#F67325]/3 to-[#173152]/3 opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-0">
                            </div>
                            <div class="flex items-start relative z-10">
                                <div
                                    class="w-16 h-16 bg-gradient-to-br from-[#173152] to-[#192F51] rounded-2xl flex items-center justify-center flex-shrink-0 mr-4 group-hover:scale-110 transition-transform duration-300 shadow-lg">
                                    <i class="fas fa-phone text-2xl text-white"></i>
                                </div>
                                <div class="flex-1">
                                    <h3
                                        class="text-xl font-bold text-[#173152] mb-3 group-hover:text-[#F67325] transition-colors duration-300">
                                        Phone Number</h3>
                                    <script>
function openPhone() {
    if (/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)) {
        window.location.href = 'tel:+918128148645';
    } else {
        window.open('https://wa.me/918128148645', '_blank');
    }
}
</script>
                                    <a href="javascript:void(0)" onclick="openPhone()"
                                        class="text-gray-600 hover:text-[#F67325] transition-colors duration-300 font-semibold text-lg block">
                                        +91 8128148645
                                    </a>
                                    <p class="text-gray-500 text-xs mt-1">Click to Call / WhatsApp</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Email & GST Row -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-6 mb-6">
                        <!-- Email Card -->
                        <div
                            class="relative bg-white rounded-2xl shadow-lg p-6 border border-gray-100 hover:shadow-2xl transition-all duration-300 group hover-lift overflow-hidden">
                            <div
                                class="absolute inset-0 bg-gradient-to-br from-[#F67325]/3 to-[#173152]/3 opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-0">
                            </div>
                            <div class="flex items-start relative z-10">
                                <div
                                    class="w-16 h-16 bg-gradient-to-br from-[#F67325] to-[#FFA366] rounded-2xl flex items-center justify-center flex-shrink-0 mr-4 group-hover:scale-110 transition-transform duration-300 shadow-lg">
                                    <i class="fas fa-envelope text-2xl text-white"></i>
                                </div>
                                <div class="flex-1">
                                    <h3
                                        class="text-xl font-bold text-[#173152] mb-3 group-hover:text-[#F67325] transition-colors duration-300">
                                        Email Address</h3>
                                    <a href="https://mail.google.com/mail/?view=cm&fs=1&to=hello.vertexenterprise@gmail.com" target="_blank"
                                        class="text-gray-600 hover:text-[#F67325] transition-colors duration-300 text-sm break-all">
                                        hello.vertexenterprise@gmail.com
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- GST Card -->
                        <div
                            class="relative bg-white rounded-2xl shadow-lg p-6 border border-gray-100 hover:shadow-2xl transition-all duration-300 group hover-lift overflow-hidden">
                            <div
                                class="absolute inset-0 bg-gradient-to-br from-[#F67325]/3 to-[#173152]/3 opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-0">
                            </div>
                            <div class="flex items-start relative z-10">
                                <div
                                    class="w-16 h-16 bg-gradient-to-br from-[#173152] to-[#192F51] rounded-2xl flex items-center justify-center flex-shrink-0 mr-4 group-hover:scale-110 transition-transform duration-300 shadow-lg">
                                    <i class="fas fa-file-invoice text-2xl text-white"></i>
                                </div>
                                <div class="flex-1">
                                    <h3
                                        class="text-xl font-bold text-[#173152] mb-3 group-hover:text-[#F67325] transition-colors duration-300">
                                        GST Number</h3>
                                    <p class="text-gray-600 font-mono text-sm">24ABCDE1234F1Z2</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Business Hours Card -->
                    <div
                        class="bg-gradient-to-br from-[#173152] via-[#192F51] to-[#173152] text-white rounded-2xl shadow-2xl p-8 relative overflow-hidden hover-glitter">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-white/5 rounded-full blur-2xl"></div>
                        <div class="absolute bottom-0 left-0 w-32 h-32 bg-[#F67325]/10 rounded-full blur-2xl"></div>
                        <div class="relative z-10">
                            <div class="flex items-center mb-6">
                                <div
                                    class="w-14 h-14 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center mr-4">
                                    <i class="fas fa-clock text-2xl text-white"></i>
                                </div>
                                <h3 class="text-2xl font-bold">Business Hours</h3>
                            </div>
                            <div class="space-y-4">
                                <div class="flex justify-between items-center pb-4 border-b border-white/10">
                                    <div class="flex items-center">
                                        <i class="fas fa-calendar-week text-[#F67325] mr-3"></i>
                                        <span class="text-gray-200">Monday - Friday</span>
                                    </div>
                                    <span class="font-bold text-lg">8:00 AM - 7:00 PM</span>
                                </div>
                                <div class="flex justify-between items-center pb-4 border-b border-white/10">
                                    <div class="flex items-center">
                                        <i class="fas fa-calendar-day text-[#F67325] mr-3"></i>
                                        <span class="text-gray-200">Saturday</span>
                                    </div>
                                    <span class="font-bold text-lg">8:00 AM - 5:00 PM</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <div class="flex items-center">
                                        <i class="fas fa-calendar-times text-[#F67325] mr-3"></i>
                                        <span class="text-gray-200">Sunday</span>
                                    </div>
                                    <span class="font-bold text-lg text-red-300">Closed</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Action Buttons -->
                    <div class="grid grid-cols-2 gap-4">
                        <a href="https://wa.me/918128148645" target="_blank"
                            class="bg-white rounded-xl shadow-lg p-4 text-center hover:shadow-xl transition-all duration-300 group border border-gray-100 hover:border-[#F67325]">
                            <div
                                class="w-12 h-12 bg-[#F67325]/10 rounded-lg flex items-center justify-center mx-auto mb-3 group-hover:bg-[#F67325] transition-colors">
                                <i class="fas fa-phone text-[#F67325] group-hover:text-white transition-colors"></i>
                            </div>
                            <p
                                class="text-sm font-semibold text-[#173152] group-hover:text-[#F67325] transition-colors">
                                Call Now</p>
                        </a>
                        <a href="https://mail.google.com/mail/?view=cm&fs=1&to=hello.vertexenterprise@gmail.com" target="_blank"
                            class="bg-white rounded-xl shadow-lg p-4 text-center hover:shadow-xl transition-all duration-300 group border border-gray-100 hover:border-[#F67325]">
                            <div
                                class="w-12 h-12 bg-[#F67325]/10 rounded-lg flex items-center justify-center mx-auto mb-3 group-hover:bg-[#F67325] transition-colors">
                                <i class="fas fa-envelope text-[#F67325] group-hover:text-white transition-colors"></i>
                            </div>
                            <p
                                class="text-sm font-semibold text-[#173152] group-hover:text-[#F67325] transition-colors">
                                Email Us</p>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="section-padding bg-white relative overflow-hidden">
        <!-- Decorative Elements -->
        <div class="absolute top-0 left-0 w-64 h-64 bg-[#F67325]/5 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-64 h-64 bg-[#173152]/5 rounded-full blur-3xl"></div>

        <div class="container mx-auto px-4 relative z-10">
            <div class="text-center mb-12" data-aos="fade-up">
                <span
                    class="inline-block text-[#F67325] font-semibold text-sm uppercase tracking-wider mb-4">Location</span>
                <h2 class="text-4xl md:text-5xl font-extrabold text-[#173152] mb-4">Find Us on Map</h2>
                <p class="text-gray-600 text-lg max-w-2xl mx-auto">Visit our manufacturing facility or get directions
                    to our location</p>
            </div>
            <div class="rounded-2xl overflow-hidden shadow-2xl border-4 border-white" data-aos="zoom-in">
<iframe 
                    src="https://maps.google.com/maps?q=Sutex%20Bank%20College%20of%20Computer%20Applications%20and%20Science%20Amroli%20Surat&t=&z=15&ie=UTF8&iwloc=&output=embed"
                    width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade" class="w-full h-[400px]">
                </iframe>
                <a href="https://www.google.com/maps/dir//Sutex+Bank+College+of+Computer+Applications+and+Science+Amroli+Surat" target="_blank" class="text-[#F67325] text-sm font-semibold mt-2 inline-block hover:underline">
                    <i class="fas fa-directions mr-1"></i> Get Directions
                </a>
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

                {{-- Buttons --}}
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    @foreach ($footer->links as $link)
                        <a href="{{ str_starts_with($link['url'], 'http') || str_starts_with($link['url'], 'tel:')
                            ? $link['url']
                            : route($link['url']) }}"
                            class="{{ $link['class'] }}">
                            {{ $link['title'] }}
                        </a>
                    @endforeach
                </div>

            </div>
        </section>
    @endif
</x-guest-layout>
