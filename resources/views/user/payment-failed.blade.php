<x-guest-layout>
    <section class="min-h-[60vh] flex items-center justify-center bg-gray-50">
        <div class="text-center max-w-md mx-auto px-4">
            <div class="w-24 h-24 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-times text-5xl text-red-600"></i>
            </div>
            <h1 class="text-3xl font-bold text-primary mb-4">Payment Failed</h1>
            <p class="text-gray-600 mb-8">Unfortunately, your payment could not be processed. Please try again or contact our support team for assistance.</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('home') }}" class="bg-[#F67325] hover:bg-[#D65F14] text-white px-8 py-3 rounded-lg font-semibold transition-all duration-300">
                    <i class="fas fa-home mr-2"></i> Go to Home
                </a>
                <a href="{{ route('contact') }}" class="bg-[#173152] hover:bg-[#192F51] text-white px-8 py-3 rounded-lg font-semibold transition-all duration-300">
                    <i class="fas fa-headset mr-2"></i> Contact Support
                </a>
            </div>
        </div>
    </section>
</x-guest-layout>
