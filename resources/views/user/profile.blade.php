<x-guest-layout>
    <!-- Page Header -->
    <section class="bg-gradient-to-br from-primary via-primary-dark to-primary text-white py-12 md:py-20 relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute inset-0" style="background-image: url('{{ asset('assets/images/about-hero.png') }}'); background-size: cover; background-position: center;"></div>
        </div>
        <div class="container mx-auto px-4 relative z-10 text-center">
            <span class="inline-block bg-secondary/20 text-secondary px-4 py-2 rounded-full text-sm font-semibold mb-3">Account Settings</span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold mb-4">My Profile</h1>
            <p class="text-lg md:text-xl text-gray-200 font-light max-w-2xl mx-auto">Manage your personal information and security</p>
        </div>
    </section>

    <!-- Profile Section -->
    <section class="section-padding bg-gray-50 min-h-[600px]">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Sidebar -->
                    <div class="lg:col-span-1 space-y-6">
                        <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100 text-center">
                            <div class="w-24 h-24 rounded-full bg-secondary mx-auto mb-6 flex items-center justify-center text-white text-4xl font-black shadow-lg">
                                {{ substr($user->name, 0, 1) }}
                            </div>
                            <h3 class="text-xl font-bold text-primary mb-1">{{ $user->name }}</h3>
                            <p class="text-gray-500 text-sm mb-6">{{ $user->email }}</p>
                            <div class="pt-6 border-t border-gray-50">
                                <span class="inline-block px-4 py-1.5 bg-green-100 text-green-700 rounded-full text-xs font-bold uppercase tracking-wider">
                                    {{ ucfirst($user->role) }} Account
                                </span>
                            </div>
                        </div>

                        <nav class="bg-white rounded-3xl p-4 shadow-sm border border-gray-100">
                            <ul class="space-y-2">
                                <li>
                                    <a href="#" class="flex items-center space-x-3 px-6 py-4 bg-orange-50 text-secondary rounded-2xl font-bold transition-all">
                                        <i class="fas fa-user-circle"></i>
                                        <span>Personal Info</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('user.orders') }}" class="flex items-center space-x-3 px-6 py-4 text-gray-500 hover:bg-gray-50 hover:text-primary rounded-2xl font-bold transition-all">
                                        <i class="fas fa-shopping-bag"></i>
                                        <span>My Orders</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" class="flex items-center space-x-3 px-6 py-4 text-gray-500 hover:bg-gray-50 hover:text-primary rounded-2xl font-bold transition-all">
                                        <i class="fas fa-shield-alt"></i>
                                        <span>Security</span>
                                    </a>
                                </li>
                            </ul>
                        </nav>
                    </div>

                    <!-- Main Form -->
                    <div class="lg:col-span-2">
                        <div class="bg-white rounded-3xl p-8 md:p-12 shadow-sm border border-gray-100 h-full">
                            <h2 class="text-2xl font-bold text-primary mb-8">Personal Information</h2>
                            
                            <form action="#" method="POST" class="space-y-6">
                                @csrf
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div class="space-y-2">
                                        <label class="text-sm font-bold text-gray-600 ml-1">Full Name</label>
                                        <input type="text" name="name" value="{{ $user->name }}" class="w-full px-6 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-secondary/20 focus:border-secondary transition-all outline-none font-medium" readonly>
                                    </div>
                                    <div class="space-y-2">
                                        <label class="text-sm font-bold text-gray-600 ml-1">Email Address</label>
                                        <input type="email" name="email" value="{{ $user->email }}" class="w-full px-6 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-secondary/20 focus:border-secondary transition-all outline-none font-medium" readonly>
                                    </div>
                                    <div class="space-y-2">
                                        <label class="text-sm font-bold text-gray-600 ml-1">Phone Number</label>
                                        <input type="tel" name="phone" placeholder="Not provided" class="w-full px-6 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-secondary/20 focus:border-secondary transition-all outline-none font-medium" readonly>
                                    </div>
                                    <div class="space-y-2">
                                        <label class="text-sm font-bold text-gray-600 ml-1">Member Since</label>
                                        <input type="text" value="{{ $user->created_at->format('M Y') }}" class="w-full px-6 py-4 bg-gray-50 border border-gray-100 rounded-2xl outline-none font-medium" readonly>
                                    </div>
                                </div>

                                <div class="pt-8">
                                    <div class="p-6 bg-blue-50 border border-blue-100 rounded-3xl flex items-start space-x-4">
                                        <div class="w-10 h-10 rounded-xl bg-blue-100 flex items-center justify-center text-blue-600 flex-shrink-0">
                                            <i class="fas fa-info-circle"></i>
                                        </div>
                                        <div>
                                            <p class="text-blue-800 font-bold mb-1 border-b border-blue-200 pb-1">Profile Editing Disabled</p>
                                            <p class="text-blue-600 text-sm font-medium">To update your account information, please contact our support team at <a href="mailto:hello.vertexenterprise@gmail.com" class="text-[#F67325] hover:underline">hello.vertexenterprise@gmail.com</a> for security verification.</p>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-guest-layout>
