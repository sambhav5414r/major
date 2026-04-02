@props(['heroes', 'menus', 'items'])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VERTEX Enterprise - Manufacturer of Food Machinery | Innovation For Life</title>
    <meta name="description" content="VERTEX Enterprise - Leading manufacturer of food machinery including roti making machines, khakhra making machines, and dough processing equipment. Making manufacturing easy.">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        theme: {
          extend: {
            colors: {
              'primary': '#173152',
              'secondary': '#F67325',
              'primary-dark': '#192F51',
              'secondary-light': '#FFA366',
            },
            fontFamily: {
              'sans': ['Inter', 'system-ui', 'sans-serif'],
            },
          },
        },
      }
    </script>

    <!-- Owl Carousel CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">

    <!-- AOS Animation Library CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
    <style>
      body { font-family: 'Inter', sans-serif; overflow-x: hidden; }
    </style>
</head>
<body class="bg-gray-50 antialiased">
    <!-- Top Bar -->
    <!-- Main Header -->
    @include('user.components.nav', compact('menus', 'items'))
    {{ $slot }}

    <!-- Footer -->
    @include('user.components.footer')

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

    <script>
        toastr.options = {
            "closeButton": true,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "timeOut": "5000",
            "showMethod": "slideDown",
            "hideMethod": "slideUp"
        };

        @if (session('success'))
            toastr.success("{{ session('success') }}");
        @endif

        @if (session('error'))
            toastr.error("{{ session('error') }}");
        @endif
    </script>

    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
    <script>window.Swal = Swal;</script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.delete-btn').forEach(function(btn) {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    const form = this.closest('form');
                    const title = this.getAttribute('data-title') || 'Are you sure?';
                    const text = this.getAttribute('data-text') || 'You won\'t be able to revert this!';
                    
                    Swal.fire({
                        title: title,
                        text: text,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc3545',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Yes, delete it!',
                        cancelButtonText: 'Cancel'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });

            document.querySelectorAll('.logout-btn').forEach(function(btn) {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    const targetFormId = this.getAttribute('data-logout-form');
                    const form = targetFormId ? document.getElementById(targetFormId) : this.closest('form');
                    if (!form) {
                        return;
                    }
                    
                    Swal.fire({
                        title: 'Logout?',
                        text: 'Are you sure you want to logout?',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#173152',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Yes, logout!',
                        cancelButtonText: 'Cancel'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>

    <!-- Owl Carousel JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

    <!-- Custom JS -->
    <script src="{{ asset('assets/js/app.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>

    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            AOS.init({
                duration: 1000,
                once: true,
                offset: 100,
                easing: 'ease-in-out-sine',
            });
        });
    </script>

    @stack('scripts')

    <x-chatbot />


    <!-- Mobile Menu Toggle -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuBtn = document.getElementById('mobile-menu-btn');
            const mobileMenu = document.getElementById('mobile-menu');
            const mobileMenuIcon = document.getElementById('mobile-menu-icon');

            if (mobileMenuBtn && mobileMenu && mobileMenuIcon) {
                mobileMenuBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();

                    const isHidden = mobileMenu.classList.contains('hidden');

                    if (isHidden) {
                        mobileMenu.classList.remove('hidden');
                        mobileMenuIcon.classList.remove('fa-bars');
                        mobileMenuIcon.classList.add('fa-times');
                    } else {
                        mobileMenu.classList.add('hidden');
                        mobileMenuIcon.classList.remove('fa-times');
                        mobileMenuIcon.classList.add('fa-bars');
                    }
                });

                // Close menu when clicking on links
                const mobileLinks = mobileMenu.querySelectorAll('a');
                mobileLinks.forEach(link => {
                    link.addEventListener('click', function() {
                        mobileMenu.classList.add('hidden');
                        mobileMenuIcon.classList.remove('fa-times');
                        mobileMenuIcon.classList.add('fa-bars');
                    });
                });

                // Close menu when clicking outside
                document.addEventListener('click', function(e) {
                    if (!mobileMenu.contains(e.target) && !mobileMenuBtn.contains(e.target)) {
                        if (!mobileMenu.classList.contains('hidden')) {
                            mobileMenu.classList.add('hidden');
                            mobileMenuIcon.classList.remove('fa-times');
                            mobileMenuIcon.classList.add('fa-bars');
                        }
                    }
                });
            }

            // Filter Functionality
            const filterButtons = document.querySelectorAll('.filter-btn');
            const gallerySections = document.querySelectorAll('.gallery-section');
            const galleryItems = document.querySelectorAll('.gallery-item');

            // Initialize: Set "All" button as active by default
            const allButton = document.querySelector('.filter-btn[data-filter="all"]');
            if (allButton) {
                allButton.classList.add('active', 'bg-[#F67325]', 'text-white', 'shadow-lg');
                allButton.classList.remove('bg-gray-100', 'text-[#173152]');
            }

            filterButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const filter = this.getAttribute('data-filter');

                    // Update active button
                    filterButtons.forEach(btn => {
                        btn.classList.remove('active', 'hover:!bg-[#F67325]', 'bg-[#F67325]', 'text-white', 'shadow-lg');
                        btn.classList.add('bg-gray-100', 'text-[#173152]');
                    });
                    this.classList.add('active', 'hover:!bg-[#F67325]', 'bg-[#F67325]', 'text-white', 'shadow-lg');
                    this.classList.remove('bg-gray-100', 'text-[#173152]');

                    // Filter sections
                    gallerySections.forEach(section => {
                        if (filter === 'all' || section.getAttribute('data-category') === filter) {
                            section.style.display = 'block';
                            setTimeout(() => {
                                section.style.opacity = '1';
                                section.style.transform = 'translateY(0)';
                            }, 10);
                        } else {
                            section.style.opacity = '0';
                            section.style.transform = 'translateY(20px)';
                            setTimeout(() => {
                                section.style.display = 'none';
                            }, 300);
                        }
                    });
                });
            });

            // Lightbox Functionality
            const lightbox = document.getElementById('lightbox');
            const lightboxImg = document.getElementById('lightbox-img');
            const lightboxClose = document.getElementById('lightbox-close');
            const lightboxPrev = document.getElementById('lightbox-prev');
            const lightboxNext = document.getElementById('lightbox-next');
            let currentImageIndex = 0;
            let images = [];

            // Collect all gallery images
            galleryItems.forEach(item => {
                const img = item.querySelector('img');
                if (img) {
                    images.push({
                        src: img.src,
                        alt: img.alt
                    });
                }
            });

            // Open lightbox
            galleryItems.forEach((item, index) => {
                item.addEventListener('click', function() {
                    const img = this.querySelector('img');
                    if (img) {
                        currentImageIndex = Array.from(galleryItems).indexOf(this);
                        openLightbox(currentImageIndex);
                    }
                });
            });

            function openLightbox(index) {
                if (images.length === 0) return;
                currentImageIndex = index;
                lightboxImg.src = images[currentImageIndex].src;
                lightboxImg.alt = images[currentImageIndex].alt;
                lightbox.style.display = 'flex';
                document.body.style.overflow = 'hidden';
            }

            function closeLightbox() {
                lightbox.style.display = 'none';
                document.body.style.overflow = 'auto';
            }

            function showNextImage() {
                currentImageIndex = (currentImageIndex + 1) % images.length;
                lightboxImg.src = images[currentImageIndex].src;
                lightboxImg.alt = images[currentImageIndex].alt;
            }

            function showPrevImage() {
                currentImageIndex = (currentImageIndex - 1 + images.length) % images.length;
                lightboxImg.src = images[currentImageIndex].src;
                lightboxImg.alt = images[currentImageIndex].alt;
            }

            // Lightbox event listeners
            if (lightboxClose) {
                lightboxClose.addEventListener('click', closeLightbox);
            }
            if (lightboxNext) {
                lightboxNext.addEventListener('click', showNextImage);
            }
            if (lightboxPrev) {
                lightboxPrev.addEventListener('click', showPrevImage);
            }
            if (lightbox) {
                lightbox.addEventListener('click', function(e) {
                    if (e.target === lightbox) {
                        closeLightbox();
                    }
                });
            }

            // Keyboard navigation
            document.addEventListener('keydown', function(e) {
                if (lightbox.style.display === 'flex') {
                    if (e.key === 'Escape') {
                        closeLightbox();
                    } else if (e.key === 'ArrowRight') {
                        showNextImage();
                    } else if (e.key === 'ArrowLeft') {
                        showPrevImage();
                    }
                }
            });
        });
        // Blog data
        const blogPosts = {
            1: {
            title: "Advanced Chapati Making Machine For Consistent Size & Soft Rotis",
            date: "21-Nov-2025",
            image: "assets/images/Product (3).jpg",
            content: `
                <p class="text-gray-700 leading-relaxed text-base md:text-lg mb-4">
                This Advanced Chapati Making Machine makes chapati preparation <strong>very simple and fast.</strong> Anyone can use it without any special skill. It helps you make soft, round, and same-size chapatis in large quantity every day. This machine saves time, reduces hard <strong>manual work, and gives smooth and quick chapati production.</strong>
                </p>
                <p class="text-gray-700 leading-relaxed text-base md:text-lg mb-4">
                This machine is perfect for hotels, restaurants, canteens, hostels, mess, catering services, and food industries. Wherever <strong>chapatis are required in bulk, this machine is a great help.</strong> It keeps the same quality and size of chapatis from morning to night, so customers get the best taste every time.
                </p>
                <p class="text-gray-700 leading-relaxed text-base md:text-lg mb-6">
                The machine is made from strong and long-lasting material. It requires very little maintenance and works with low electricity use, which helps you save money. You can easily set the <strong>chapati size and thickness as per your need.</strong> It runs smoothly and gives nonstop chapati output, making your kitchen work easier.
                </p>
                <div class="bg-gray-50 rounded-xl p-6 md:p-8 mb-6 border-l-4 border-secondary">
                <h3 class="text-xl md:text-2xl font-bold text-primary mb-4">Key Features:</h3>
                <ul class="space-y-3 text-gray-700">
                    <li class="flex items-start">
                    <i class="fas fa-check-circle text-secondary mr-3 mt-1 flex-shrink-0"></i>
                    <span><strong>Fast Production Capacity</strong> - Produces a large number of chapatis quickly to save time and increase output.</span>
                    </li>
                    <li class="flex items-start">
                    <i class="fas fa-check-circle text-secondary mr-3 mt-1 flex-shrink-0"></i>
                    <span><strong>Hygienic & No Hand Touch</strong> - Chapatis are made without hand touch, keeping food clean and safe.</span>
                    </li>
                    <li class="flex items-start">
                    <i class="fas fa-check-circle text-secondary mr-3 mt-1 flex-shrink-0"></i>
                    <span><strong>Saves Labour Cost</strong> - Reduces the need for many workers, helping you save money on labour.</span>
                    </li>
                    <li class="flex items-start">
                    <i class="fas fa-check-circle text-secondary mr-3 mt-1 flex-shrink-0"></i>
                    <span><strong>Easy to Use</strong> - Simple operation anyone can run the machine without special training.</span>
                    </li>
                    <li class="flex items-start">
                    <i class="fas fa-check-circle text-secondary mr-3 mt-1 flex-shrink-0"></i>
                    <span><strong>Low Electricity Use</strong> - Consumes less power, helping you reduce running cost.</span>
                    </li>
                    <li class="flex items-start">
                    <i class="fas fa-check-circle text-secondary mr-3 mt-1 flex-shrink-0"></i>
                    <span><strong>Adjustable Size & Thickness</strong> - You can set chapati size and thickness as per your requirement.</span>
                    </li>
                </ul>
                </div>
            `
            },
            2: {
            title: "Energy-Efficient Dough Ball Cutting Machine For Fast Output",
            date: "11-Nov-2025",
            image: "assets/images/Product (4).png",
            content: `
                <p class="text-gray-700 leading-relaxed text-base md:text-lg mb-4">
                Our Energy-Efficient Dough Ball Cutting Machine is designed to <strong>maximize productivity while minimizing energy consumption.</strong> This advanced machine helps you cut dough balls quickly and accurately, ensuring consistent size and quality for your roti and chapati production.
                </p>
                <p class="text-gray-700 leading-relaxed text-base md:text-lg mb-4">
                Perfect for commercial kitchens, restaurants, and food processing units, this machine <strong>significantly reduces manual labor and increases output efficiency.</strong> The precision cutting mechanism ensures uniform dough balls every time, leading to consistent final products.
                </p>
                <p class="text-gray-700 leading-relaxed text-base md:text-lg mb-6">
                Built with durable materials and energy-saving technology, this machine offers <strong>low operational costs and high reliability.</strong> Easy to operate and maintain, it's an essential tool for any food production facility looking to scale their operations.
                </p>
                <div class="bg-gray-50 rounded-xl p-6 md:p-8 mb-6 border-l-4 border-secondary">
                <h3 class="text-xl md:text-2xl font-bold text-primary mb-4">Key Features:</h3>
                <ul class="space-y-3 text-gray-700">
                    <li class="flex items-start">
                    <i class="fas fa-check-circle text-secondary mr-3 mt-1 flex-shrink-0"></i>
                    <span><strong>Energy Efficient</strong> - Low power consumption reduces operational costs significantly.</span>
                    </li>
                    <li class="flex items-start">
                    <i class="fas fa-check-circle text-secondary mr-3 mt-1 flex-shrink-0"></i>
                    <span><strong>Fast Output</strong> - High-speed cutting mechanism for increased productivity.</span>
                    </li>
                    <li class="flex items-start">
                    <i class="fas fa-check-circle text-secondary mr-3 mt-1 flex-shrink-0"></i>
                    <span><strong>Precision Cutting</strong> - Ensures uniform dough ball size for consistent results.</span>
                    </li>
                    <li class="flex items-start">
                    <i class="fas fa-check-circle text-secondary mr-3 mt-1 flex-shrink-0"></i>
                    <span><strong>Easy Maintenance</strong> - Simple design makes cleaning and maintenance hassle-free.</span>
                    </li>
                </ul>
                </div>
            `
            },
            3: {
            title: "Powerful Commercial Dough Kneader Machine For Restaurant & Hotel Use",
            date: "21-Oct-2025",
            image: "assets/images/Product (5).png",
            content: `
                <p class="text-gray-700 leading-relaxed text-base md:text-lg mb-4">
                Our Powerful Commercial Dough Kneader Machine is engineered for <strong>heavy-duty use in restaurants, hotels, and large-scale food production facilities.</strong> This robust machine handles large batches of dough with ease, ensuring perfect consistency and texture every time.
                </p>
                <p class="text-gray-700 leading-relaxed text-base md:text-lg mb-4">
                Designed with commercial-grade components, this kneader <strong>reduces manual labor by up to 80% while maintaining superior dough quality.</strong> The powerful motor and advanced mixing mechanism ensure thorough kneading, resulting in better texture and taste.
                </p>
                <p class="text-gray-700 leading-relaxed text-base md:text-lg mb-6">
                With its stainless steel construction and easy-to-clean design, this machine <strong>meets all hygiene standards required for commercial food production.</strong> It's the perfect solution for establishments that need reliable, high-capacity dough preparation.
                </p>
                <div class="bg-gray-50 rounded-xl p-6 md:p-8 mb-6 border-l-4 border-secondary">
                <h3 class="text-xl md:text-2xl font-bold text-primary mb-4">Key Features:</h3>
                <ul class="space-y-3 text-gray-700">
                    <li class="flex items-start">
                    <i class="fas fa-check-circle text-secondary mr-3 mt-1 flex-shrink-0"></i>
                    <span><strong>Heavy-Duty Performance</strong> - Handles large batches efficiently for commercial use.</span>
                    </li>
                    <li class="flex items-start">
                    <i class="fas fa-check-circle text-secondary mr-3 mt-1 flex-shrink-0"></i>
                    <span><strong>Superior Dough Quality</strong> - Advanced kneading mechanism ensures perfect texture.</span>
                    </li>
                    <li class="flex items-start">
                    <i class="fas fa-check-circle text-secondary mr-3 mt-1 flex-shrink-0"></i>
                    <span><strong>Hygienic Design</strong> - Stainless steel construction meets food safety standards.</span>
                    </li>
                    <li class="flex items-start">
                    <i class="fas fa-check-circle text-secondary mr-3 mt-1 flex-shrink-0"></i>
                    <span><strong>Time Saving</strong> - Reduces manual kneading time significantly.</span>
                    </li>
                </ul>
                </div>
            `
            },
            4: {
            title: "Top Pulverizer Machine Manufacturer In India For Grinding Solution",
            date: "11-Oct-2025",
            image: "assets/images/Product (6).png",
            content: `
                <p class="text-gray-700 leading-relaxed text-base md:text-lg mb-4">
                As a leading pulverizer machine manufacturer in India, we provide <strong>high-quality grinding solutions for various food processing applications.</strong> Our pulverizers are designed to grind spices, grains, and other food materials into fine powders with consistent particle size.
                </p>
                <p class="text-gray-700 leading-relaxed text-base md:text-lg mb-4">
                Our machines feature <strong>advanced grinding technology that ensures uniform particle size and preserves the natural flavor and aroma</strong> of the ingredients. Built with durable materials, these pulverizers are designed for long-term reliability and minimal maintenance.
                </p>
                <p class="text-gray-700 leading-relaxed text-base md:text-lg mb-6">
                Whether you need a small-scale pulverizer for a restaurant or a large industrial unit for food processing, <strong>we offer solutions that meet your specific requirements.</strong> Our commitment to quality and innovation makes us the preferred choice for grinding solutions across India.
                </p>
                <div class="bg-gray-50 rounded-xl p-6 md:p-8 mb-6 border-l-4 border-secondary">
                <h3 class="text-xl md:text-2xl font-bold text-primary mb-4">Key Features:</h3>
                <ul class="space-y-3 text-gray-700">
                    <li class="flex items-start">
                    <i class="fas fa-check-circle text-secondary mr-3 mt-1 flex-shrink-0"></i>
                    <span><strong>Precision Grinding</strong> - Consistent particle size for uniform results.</span>
                    </li>
                    <li class="flex items-start">
                    <i class="fas fa-check-circle text-secondary mr-3 mt-1 flex-shrink-0"></i>
                    <span><strong>Flavor Preservation</strong> - Maintains natural taste and aroma of ingredients.</span>
                    </li>
                    <li class="flex items-start">
                    <i class="fas fa-check-circle text-secondary mr-3 mt-1 flex-shrink-0"></i>
                    <span><strong>Durable Construction</strong> - Built to last with minimal maintenance requirements.</span>
                    </li>
                    <li class="flex items-start">
                    <i class="fas fa-check-circle text-secondary mr-3 mt-1 flex-shrink-0"></i>
                    <span><strong>Versatile Applications</strong> - Suitable for spices, grains, and various food materials.</span>
                    </li>
                </ul>
                </div>
            `
            },
            5: {
            title: "Why We Are The Trusted Flour Mill Machine Manufacturer In India?",
            date: "01-Oct-2025",
            image: "assets/images/Product (7).png",
            content: `
                <p class="text-gray-700 leading-relaxed text-base md:text-lg mb-4">
                With years of experience and commitment to excellence, we have established ourselves as <strong>one of the most trusted flour mill machine manufacturers in India.</strong> Our machines are known for their reliability, efficiency, and superior grinding quality.
                </p>
                <p class="text-gray-700 leading-relaxed text-base md:text-lg mb-4">
                We use <strong>premium quality materials and advanced manufacturing techniques</strong> to ensure our flour mills deliver consistent performance. Our machines are designed to handle various grains and produce fine, uniform flour that meets the highest quality standards.
                </p>
                <p class="text-gray-700 leading-relaxed text-base md:text-lg mb-6">
                Customer satisfaction is our top priority, and we provide <strong>comprehensive support including installation, training, and after-sales service.</strong> Our commitment to quality and customer service has earned us the trust of thousands of customers across India and beyond.
                </p>
                <div class="bg-gray-50 rounded-xl p-6 md:p-8 mb-6 border-l-4 border-secondary">
                <h3 class="text-xl md:text-2xl font-bold text-primary mb-4">Why Choose Us:</h3>
                <ul class="space-y-3 text-gray-700">
                    <li class="flex items-start">
                    <i class="fas fa-check-circle text-secondary mr-3 mt-1 flex-shrink-0"></i>
                    <span><strong>Proven Track Record</strong> - Years of experience in manufacturing quality flour mills.</span>
                    </li>
                    <li class="flex items-start">
                    <i class="fas fa-check-circle text-secondary mr-3 mt-1 flex-shrink-0"></i>
                    <span><strong>Quality Assurance</strong> - Rigorous testing ensures reliable performance.</span>
                    </li>
                    <li class="flex items-start">
                    <i class="fas fa-check-circle text-secondary mr-3 mt-1 flex-shrink-0"></i>
                    <span><strong>Customer Support</strong> - Comprehensive after-sales service and support.</span>
                    </li>
                    <li class="flex items-start">
                    <i class="fas fa-check-circle text-secondary mr-3 mt-1 flex-shrink-0"></i>
                    <span><strong>Innovation</strong> - Continuous improvement and adoption of latest technology.</span>
                    </li>
                </ul>
                </div>
            `
            },
            6: {
            title: "Automatic Khakhra Making Machine - Revolutionizing Traditional Food Production",
            date: "15-Sep-2025",
            image: "assets/images/Product (8).jpg",
            content: `
                <p class="text-gray-700 leading-relaxed text-base md:text-lg mb-4">
                Our Automatic Khakhra Making Machine is <strong>revolutionizing traditional khakhra production</strong> by automating the entire process from dough preparation to final packaging. This innovative machine ensures consistent quality and significantly increases production capacity.
                </p>
                <p class="text-gray-700 leading-relaxed text-base md:text-lg mb-4">
                Designed for commercial production, this machine <strong>reduces manual labor by up to 90% while maintaining the authentic taste and texture</strong> of traditional khakhras. The automated process ensures uniform thickness, perfect round shape, and consistent cooking.
                </p>
                <p class="text-gray-700 leading-relaxed text-base md:text-lg mb-6">
                With advanced temperature control and precision timing, this machine <strong>produces perfectly cooked khakhras every time.</strong> The hygienic design and easy-to-clean components make it ideal for food processing units that prioritize quality and efficiency.
                </p>
                <div class="bg-gray-50 rounded-xl p-6 md:p-8 mb-6 border-l-4 border-secondary">
                <h3 class="text-xl md:text-2xl font-bold text-primary mb-4">Key Features:</h3>
                <ul class="space-y-3 text-gray-700">
                    <li class="flex items-start">
                    <i class="fas fa-check-circle text-secondary mr-3 mt-1 flex-shrink-0"></i>
                    <span><strong>Fully Automated</strong> - Complete automation from dough to finished product.</span>
                    </li>
                    <li class="flex items-start">
                    <i class="fas fa-check-circle text-secondary mr-3 mt-1 flex-shrink-0"></i>
                    <span><strong>Consistent Quality</strong> - Uniform thickness and perfect round shape every time.</span>
                    </li>
                    <li class="flex items-start">
                    <i class="fas fa-check-circle text-secondary mr-3 mt-1 flex-shrink-0"></i>
                    <span><strong>High Production</strong> - Significantly increases output capacity.</span>
                    </li>
                    <li class="flex items-start">
                    <i class="fas fa-check-circle text-secondary mr-3 mt-1 flex-shrink-0"></i>
                    <span><strong>Hygienic Design</strong> - Easy to clean and maintain food safety standards.</span>
                    </li>
                </ul>
                </div>
            `
            }
        };

        // Get blog ID from URL
        const urlParams = new URLSearchParams(window.location.search);
        const blogId = urlParams.get('id') || '1';
        const blog = blogPosts[blogId];

        if (blog) {
            // Update page content
            document.getElementById('blog-title-header').textContent = blog.title;
            document.getElementById('blog-title-breadcrumb').textContent = blog.title;
            document.getElementById('blog-article-title').textContent = blog.title;
            document.getElementById('blog-date').textContent = blog.date;
            document.getElementById('blog-main-image').src = blog.image;
            document.getElementById('blog-main-image').alt = blog.title;
            document.getElementById('blog-content').innerHTML = blog.content;
        }

        // Form submission
        document.getElementById('quotation-form').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Thank you for your inquiry! We will contact you soon.');
            this.reset();
        });
    </script>
</body>
</html>
