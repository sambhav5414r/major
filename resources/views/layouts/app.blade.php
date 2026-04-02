<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'VERTEX Enterprise') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <!-- AOS Animation Library CSS -->
        <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

        <!-- Scripts -->
        <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
        <script src="{{ asset('assets/js/app.js') }}"></script>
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
                            'sans': ['Inter', 'sans-serif'],
                        },
                    },
                },
            }
        </script>
    </head>
    <body class="font-sans antialiased text-gray-900 overflow-x-hidden">
        <div class="min-h-screen auth-bg flex flex-col justify-center items-center p-4 sm:p-6">
            <div data-aos="zoom-in" data-aos-duration="800">
                <a href="/" class="flex flex-col items-center mb-8 group">
                    <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center shadow-2xl group-hover:scale-110 transition-transform duration-500 border-2 border-primary overflow-hidden">
                        <span class="text-primary font-bold text-xl">વર્ટેક્ષ</span>
                    </div>
                </a>
            </div>

            <div class="w-full sm:max-w-md glass-card py-8 px-10 shadow-2xl rounded-3xl z-10 border border-white/20" data-aos="fade-up" data-aos-delay="200">
                {{ $slot }}
            </div>
            
            <div class="mt-8 text-white/60 text-sm font-medium z-10" data-aos="fade-up" data-aos-delay="400">
                &copy; {{ date('Y') }} VERTEX Enterprise. All rights reserved.
            </div>
        </div>

        <!-- AOS JS -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
        <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                AOS.init({
                    duration: 1000,
                    once: true,
                    offset: 50,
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
                            cancelButtonColor: '#6b7280',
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
    </body>
</html>
