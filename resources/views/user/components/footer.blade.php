@php
    $googleDirectionsUrl = 'https://www.google.com/maps/dir/?api=1&destination=Sutex+Bank+College+of+Computer+Applications+%26+Science,+Dilip+Nagar,+Amroli,+Surat,+Gujarat';
    $phoneDisplay = '+91 8128148645';
    $phoneDigits = '918128148645';
    $phoneDialUrl = 'tel:+'.$phoneDigits;
    $phoneWhatsappUrl = 'https://wa.me/'.$phoneDigits;
    $emailAddress = 'hello.vertexenterprise@gmail.com';
    $emailComposeUrl = 'https://mail.google.com/mail/u/0/?fs=1&to=hello.vertexenterprise@gmail.com&tf=cm';
@endphp

<footer class="bg-[#173152] text-white">
    <div class="container mx-auto px-4 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
          <!-- About Section -->
          <div>
            <h3 class="text-2xl font-bold mb-6 text-white">About VERTEX</h3>
            <p class="text-gray-300 text-sm leading-relaxed mb-6">Manufacturer of Food Machinery. Making manufacturing easy with innovative solutions and quality products that transform food production.</p>
            <div class="flex items-center space-x-3">
              <div class="w-12 h-12 flex items-center justify-center border-2 border-white rounded-full">
                <span class="text-white font-bold text-lg">વર્ટેક્ષ</span>
              </div>
              <div>
                <h4 class="font-bold text-lg">
                  <span>VER</span><span class="text-[#F67325]">T</span><span>EX</span>
                </h4>
                <p class="text-xs text-gray-300">Enterprise</p>
              </div>
            </div>
          </div>

          <!-- Quick Links -->
          <div>
            <h3 class="text-2xl font-bold mb-6 text-white">Quick Links</h3>
            <ul class="space-y-3">
              <li><a href="{{ route('home') }}" class="text-gray-300 hover:text-[#F67325] transition-colors duration-300 text-sm flex items-center group">
                <span class="w-1.5 h-1.5 bg-[#F67325] rounded-full mr-2 opacity-0 group-hover:opacity-100 transition-opacity"></span>
                Home
              </a></li>
              <li><a href="{{ route('about') }}" class="text-gray-300 hover:text-[#F67325] transition-colors duration-300 text-sm flex items-center group">
                <span class="w-1.5 h-1.5 bg-[#F67325] rounded-full mr-2 opacity-0 group-hover:opacity-100 transition-opacity"></span>
                About Us
              </a></li>
              <li><a href="{{ route('products') }}" class="text-gray-300 hover:text-[#F67325] transition-colors duration-300 text-sm flex items-center group">
                <span class="w-1.5 h-1.5 bg-[#F67325] rounded-full mr-2 opacity-0 group-hover:opacity-100 transition-opacity"></span>
                Products
              </a></li>
              <li><a href="{{ route('gallery') }}" class="text-gray-300 hover:text-[#F67325] transition-colors duration-300 text-sm flex items-center group">
                <span class="w-1.5 h-1.5 bg-[#F67325] rounded-full mr-2 opacity-0 group-hover:opacity-100 transition-opacity"></span>
                Gallery
              </a></li>
              <li><a href="{{ route('contact') }}" class="text-gray-300 hover:text-[#F67325] transition-colors duration-300 text-sm flex items-center group">
                <span class="w-1.5 h-1.5 bg-[#F67325] rounded-full mr-2 opacity-0 group-hover:opacity-100 transition-opacity"></span>
                Contact Us
              </a></li>
            </ul>
          </div>

          <!-- Products -->
          <div>
            <h3 class="text-2xl font-bold mb-6 text-white">Our Products</h3>
            <ul class="space-y-3">
              <li><a href="{{ route('products', ['category' => 'roti']) }}" class="text-gray-300 hover:text-[#F67325] transition-colors duration-300 text-sm flex items-center group">
                <span class="w-1.5 h-1.5 bg-[#F67325] rounded-full mr-2 opacity-0 group-hover:opacity-100 transition-opacity"></span>
                Roti Making Machines
              </a></li>
              <li><a href="{{ route('products', ['category' => 'khakhra']) }}" class="text-gray-300 hover:text-[#F67325] transition-colors duration-300 text-sm flex items-center group">
                <span class="w-1.5 h-1.5 bg-[#F67325] rounded-full mr-2 opacity-0 group-hover:opacity-100 transition-opacity"></span>
                Khakhra Making Machines
              </a></li>
              <li><a href="{{ route('products', ['category' => 'dough']) }}" class="text-gray-300 hover:text-[#F67325] transition-colors duration-300 text-sm flex items-center group">
                <span class="w-1.5 h-1.5 bg-[#F67325] rounded-full mr-2 opacity-0 group-hover:opacity-100 transition-opacity"></span>
                Dough Processing Machines
              </a></li>
              <li><a href="{{ route('products', ['category' => 'food-processing']) }}" class="text-gray-300 hover:text-[#F67325] transition-colors duration-300 text-sm flex items-center group">
                <span class="w-1.5 h-1.5 bg-[#F67325] rounded-full mr-2 opacity-0 group-hover:opacity-100 transition-opacity"></span>
                Food Processing Equipment
              </a></li>
            </ul>
          </div>

          <!-- Contact Info -->
          <div>
            <h3 class="text-2xl font-bold mb-6 text-white">Get in Touch</h3>
            <ul class="space-y-4 text-sm">
              <li class="flex items-start">
                <i class="fas fa-map-marker-alt w-5 mr-3 mt-1 flex-shrink-0 text-[#F67325]"></i>
                <a href="{{ $googleDirectionsUrl }}" target="_blank" rel="noopener noreferrer"
                    class="text-gray-300 leading-relaxed hover:text-[#F67325] transition-colors duration-300">
                    Sutex Bank College of Computer Applications & Science, Dilip Nagar, Amroli, Surat, Gujarat
                </a>
              </li>
              <li class="flex items-center">
                <i class="fas fa-phone w-5 mr-3 flex-shrink-0 text-[#F67325]"></i>
                <a
                    href="{{ $phoneDialUrl }}"
                    data-phone-link
                    data-dial-url="{{ $phoneDialUrl }}"
                    data-whatsapp-url="{{ $phoneWhatsappUrl }}"
                    class="text-gray-300 hover:text-[#F67325] transition-colors duration-300"
                >{{ $phoneDisplay }}</a>
              </li>
              <li class="flex items-center">
                <i class="fas fa-envelope w-5 mr-3 flex-shrink-0 text-[#F67325]"></i>
                <a href="{{ $emailComposeUrl }}" target="_blank" rel="noopener noreferrer" class="text-gray-300 hover:text-[#F67325] transition-colors duration-300 break-all">{{ $emailAddress }}</a>
              </li>
              <li class="flex items-center">
                <i class="fas fa-file-invoice w-5 mr-3 flex-shrink-0 text-[#F67325]"></i>
                <span class="text-gray-300">GST: 24ABCDE1234F1Z2</span>
              </li>
            </ul>
          </div>
        </div>
      </div>

      <!-- Bottom Bar -->
      <div class="bg-[#192F51] border-t border-gray-800">
        <div class="container mx-auto px-4 py-6">
          <div class="flex flex-col md:flex-row justify-between items-center">
            <p class="text-gray-300 text-sm mb-4 md:mb-0">© 2026 VERTEX Enterprise. All Rights Reserved.</p>
            <p class="text-gray-300 text-sm font-bold uppercase tracking-wider">MANUFACTURER OF FOOD MACHINERY</p>
          </div>
        </div>
    </div>
</footer>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const phoneLink = document.querySelector('[data-phone-link]');

        if (!phoneLink) {
            return;
        }

        phoneLink.addEventListener('click', function (event) {
            const userAgent = navigator.userAgent || '';
            const isMobileUser = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(userAgent);
            const isWindowsUser = /Windows/i.test(userAgent);
            const dialUrl = this.dataset.dialUrl;
            const whatsappUrl = this.dataset.whatsappUrl;

            if (isMobileUser) {
                event.preventDefault();
                window.location.href = dialUrl;
                return;
            }

            if (isWindowsUser) {
                event.preventDefault();
                window.open(whatsappUrl, '_blank', 'noopener,noreferrer');
                return;
            }
        });
    });
</script>
