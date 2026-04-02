<div class="relative w-full overflow-hidden bg-gray-100 rounded-2xl shadow-lg">
    <div id="imageSlider-{{ $sliderId ?? 'default' }}" class="flex transition-transform duration-500 ease-out">
        @foreach($images as $index => $image)
        <div class="flex-shrink-0 w-full md:w-1/2 lg:w-1/3 p-2">
            <div class="relative rounded-xl overflow-hidden shadow-md hover:shadow-xl transition-shadow duration-300 bg-white">
                @if(isset($image['url']))
                    <img src="{{ $image['url'] }}" alt="{{ $image['alt'] ?? 'Slider Image' }}" 
                         class="w-full h-64 md:h-80 lg:h-96 object-cover">
                @else
                    <img src="{{ asset($image) }}" alt="Slider Image" 
                         class="w-full h-64 md:h-80 lg:h-96 object-cover">
                @endif
                @if(isset($image['caption']))
                    <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 to-transparent p-4">
                        <p class="text-white font-semibold">{{ $image['caption'] }}</p>
                    </div>
                @endif
            </div>
        </div>
        @endforeach
    </div>

    <button onclick="slideLeft{{ $sliderId ?? 'default' }}()" 
            class="absolute left-2 top-1/2 -translate-y-1/2 z-10 w-12 h-12 bg-white/90 hover:bg-white text-primary rounded-full shadow-xl hover:shadow-2xl transition-all flex items-center justify-center backdrop-blur-sm">
        <i class="fas fa-chevron-left text-xl"></i>
    </button>

    <button onclick="slideRight{{ $sliderId ?? 'default' }}()" 
            class="absolute right-2 top-1/2 -translate-y-1/2 z-10 w-12 h-12 bg-white/90 hover:bg-white text-primary rounded-full shadow-xl hover:shadow-2xl transition-all flex items-center justify-center backdrop-blur-sm">
        <i class="fas fa-chevron-right text-xl"></i>
    </button>

    <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2 z-10" id="dots-{{ $sliderId ?? 'default' }}">
        @foreach($images as $index => $image)
        <button onclick="goToSlide{{ $sliderId ?? 'default' }}({{ $index }})" 
                class="dot-btn w-3 h-3 rounded-full bg-white/50 hover:bg-white transition-all {{ $index === 0 ? 'bg-white w-6' : '' }}"
                data-index="{{ $index }}"></button>
        @endforeach
    </div>
</div>

@php
$sliderId = $sliderId ?? 'default';
$totalSlides = count($images);
@endphp

<script>
(function() {
    const sliderId = '{{ $sliderId }}';
    const slider = document.getElementById('imageSlider-' + sliderId);
    const dotsContainer = document.getElementById('dots-' + sliderId);
    const dots = dotsContainer ? dotsContainer.querySelectorAll('.dot-btn') : [];
    let currentIndex = 0;
    const totalSlides = {{ $totalSlides }};
    
    function getSlideWidth() {
        const width = window.innerWidth;
        if (width < 768) return 100;
        if (width < 1024) return 50;
        return 33.333;
    }

    function updateSlider() {
        const slideWidth = getSlideWidth();
        slider.style.transform = 'translateX(-' + (currentIndex * slideWidth) + '%)';
        updateDots();
    }

    function updateDots() {
        dots.forEach(function(dot, index) {
            if (index === currentIndex) {
                dot.classList.add('bg-white', 'w-6');
                dot.classList.remove('bg-white/50');
            } else {
                dot.classList.remove('bg-white', 'w-6');
                dot.classList.add('bg-white/50');
            }
        });
    }

    window['slideLeft' + sliderId] = function() {
        currentIndex--;
        if (currentIndex < 0) {
            currentIndex = totalSlides - 1;
        }
        updateSlider();
    };

    window['slideRight' + sliderId] = function() {
        currentIndex++;
        if (currentIndex >= totalSlides) {
            currentIndex = 0;
        }
        updateSlider();
    };

    window['goToSlide' + sliderId] = function(index) {
        currentIndex = index;
        updateSlider();
    };

    // Auto-play
    let autoPlayInterval = setInterval(function() {
        window['slideRight' + sliderId]();
    }, 4000);

    // Pause on hover
    slider.parentElement.addEventListener('mouseenter', function() {
        clearInterval(autoPlayInterval);
    });
    slider.parentElement.addEventListener('mouseleave', function() {
        autoPlayInterval = setInterval(function() {
            window['slideRight' + sliderId]();
        }, 4000);
    });

    // Touch support
    let touchStartX = 0;
    let touchEndX = 0;

    slider.addEventListener('touchstart', function(e) {
        touchStartX = e.changedTouches[0].screenX;
    });

    slider.addEventListener('touchend', function(e) {
        touchEndX = e.changedTouches[0].screenX;
        if (touchStartX - touchEndX > 50) {
            window['slideRight' + sliderId]();
        } else if (touchEndX - touchStartX > 50) {
            window['slideLeft' + sliderId]();
        }
    });

    // Resize handler
    window.addEventListener('resize', updateSlider);
})();
</script>
