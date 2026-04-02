<x-guest-layout>
    @php
        $videos = [
            ['id' => 1, 'title' => 'VERTEX Enterprise - Company Introduction', 'desc' => 'Watch how VERTEX Enterprise is revolutionizing the food machinery industry with innovative solutions.', 'thumb' => 'Product (1).jpg', 'videoId' => 'dQw4w9WgXcQ'],
            ['id' => 2, 'title' => 'Roti Making Machine Demo', 'desc' => 'See our ARM900 roti making machine in action with high production capacity.', 'thumb' => 'Product (1).jpg', 'videoId' => 'dQw4w9WgXcQ'],
            ['id' => 3, 'title' => 'Khakhra Making Machine', 'desc' => 'Watch the SZ05M khakhra making machine produce perfect khakhras.', 'thumb' => 'Product (2).jpg', 'videoId' => 'dQw4w9WgXcQ'],
            ['id' => 4, 'title' => 'Dough Processing Solutions', 'desc' => 'Efficient dough processing equipment for various food applications.', 'thumb' => 'Product (3).jpg', 'videoId' => 'dQw4w9WgXcQ'],
            ['id' => 5, 'title' => 'Key Features Overview', 'desc' => 'Discover the unique features that make VERTEX machines stand out.', 'thumb' => 'Product (1).jpg', 'videoId' => 'dQw4w9WgXcQ'],
            ['id' => 6, 'title' => 'Our Production Facility', 'desc' => 'Take a tour of our state-of-the-art manufacturing facility.', 'thumb' => 'Product (2).jpg', 'videoId' => 'dQw4w9WgXcQ'],
        ];
    @endphp

    <!-- Video Modal -->
    <div id="videoModal" class="fixed inset-0 z-50 hidden">
        <div class="absolute inset-0 bg-black/90" onclick="closeVideoModal()"></div>
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-full max-w-4xl px-4">
            <div class="relative bg-black rounded-xl overflow-hidden">
                <button onclick="closeVideoModal()" class="absolute top-4 right-4 z-10 w-10 h-10 bg-white/20 hover:bg-white/40 rounded-full flex items-center justify-center text-white text-xl">
                    <i class="fas fa-times"></i>
                </button>
                <div class="aspect-video">
                    <iframe id="videoFrame" class="w-full h-full" src="" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>

    <!-- Video Gallery Section -->
    <section class="section-padding bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16" data-aos="fade-down">
                <span class="inline-block text-secondary font-semibold text-sm uppercase tracking-wider mb-4">Our Videos</span>
                <h2 class="text-4xl md:text-5xl font-extrabold text-primary mb-6">Watch Our Videos</h2>
                <p class="text-gray-600 text-lg max-w-2xl mx-auto">Explore our machinery in action and see how VERTEX Enterprise delivers quality food processing solutions</p>
            </div>

            <!-- Main Featured Video -->
            <div class="mb-16" data-aos="zoom-in" data-aos-delay="100">
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden cursor-pointer" onclick="openVideo('dQw4w9WgXcQ')">
                    <div class="relative aspect-video bg-gray-900 group">
                        <img src="{{ asset('assets/images/Product (1).jpg') }}" alt="Featured Video" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-black/30 group-hover:bg-black/50 transition-all duration-300 flex items-center justify-center">
                            <div class="w-20 h-20 bg-secondary rounded-full flex items-center justify-center transform group-hover:scale-110 transition-transform duration-300 shadow-xl">
                                <i class="fas fa-play text-white text-3xl ml-1"></i>
                            </div>
                        </div>
                    </div>
                    <div class="p-8">
                        <h3 class="text-2xl font-bold text-primary mb-3">VERTEX Enterprise - Company Introduction</h3>
                        <p class="text-gray-600 text-lg">Watch how VERTEX Enterprise is revolutionizing the food machinery industry with innovative solutions.</p>
                    </div>
                </div>
            </div>

            <!-- Video Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($videos as $index => $video)
                <div class="bg-white rounded-xl shadow-lg overflow-hidden group hover-lift transition-all duration-300 cursor-pointer" onclick="openVideo('{{ $video['videoId'] }}')" data-aos="zoom-in" data-aos-delay="{{ $index * 100 + 100 }}">
                    <div class="relative aspect-video bg-gray-900 overflow-hidden">
                        <img src="{{ asset('assets/images/' . $video['thumb']) }}" alt="{{ $video['title'] }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        <div class="absolute inset-0 bg-black/30 group-hover:bg-black/50 transition-all duration-300 flex items-center justify-center">
                            <div class="w-16 h-16 bg-secondary rounded-full flex items-center justify-center transform group-hover:scale-110 transition-transform duration-300">
                                <i class="fas fa-play text-white text-2xl ml-1"></i>
                            </div>
                        </div>
                    </div>
                    <div class="p-6">
                        <h4 class="text-lg font-bold text-primary mb-2 group-hover:text-secondary transition-colors duration-300">{{ $video['title'] }}</h4>
                        <p class="text-gray-600 text-sm">{{ $video['desc'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Contact CTA -->
            <div class="mt-16 text-center" data-aos="fade-up">
                <h3 class="text-2xl md:text-3xl font-bold text-primary mb-4">Want to See More?</h3>
                <p class="text-gray-600 text-lg mb-6">Contact us to schedule a live demonstration or visit our facility.</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('contact') }}" class="bg-[#F67325] hover:bg-[#D65F14] text-white px-8 py-3.5 font-semibold rounded-lg shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-300 inline-block text-center">Contact Us</a>
                    <a href="{{ route('products') }}" class="bg-transparent text-[#173152] border-2 border-[#173152] hover:bg-[#173152] hover:text-white px-8 py-3.5 font-semibold rounded-lg shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-300 inline-block text-center">View Products</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    @if ($footer)
        <section class="section-padding bg-gradient-to-br from-primary via-primary-dark to-primary text-white">
            <div class="container mx-auto px-4 text-center">
                <h2 class="text-4xl md:text-5xl font-extrabold mb-6" data-aos="zoom-in">
                    {{ $footer->title ?? 'Ready to Transform Your Production?' }}
                </h2>
                @if ($footer->description)
                    <p class="text-xl mb-10 text-gray-200" data-aos="fade-up" data-aos-delay="100">
                        {{ $footer->description }}
                    </p>
                @endif
                @if ($footer->links && count($footer->links) > 0)
                    <div class="flex flex-col sm:flex-row gap-4 justify-center" data-aos="fade-up" data-aos-delay="200">
                        @foreach ($footer->links as $link)
                            <a href="{{ $link['url'] ?? '#' }}"
                                class="{{ $link['class'] ?? 'bg-secondary text-white px-10 py-4 rounded-lg text-lg font-semibold hover:bg-secondary-light transition-all duration-300 shadow-xl hover:shadow-2xl transform hover:-translate-y-1 hover:scale-105 active:scale-95' }}">
                                {{ $link['title'] ?? 'Button' }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    @endif

    @push('scripts')
    <script>
        function openVideo(videoId) {
            const modal = document.getElementById('videoModal');
            const frame = document.getElementById('videoFrame');
            frame.src = 'https://www.youtube.com/embed/' + videoId + '?autoplay=1';
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeVideoModal() {
            const modal = document.getElementById('videoModal');
            const frame = document.getElementById('videoFrame');
            frame.src = '';
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeVideoModal();
            }
        });
    </script>
    @endpush
</x-guest-layout>
