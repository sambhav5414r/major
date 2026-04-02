<x-app-layout>
    <div class="mb-8 text-center">
        <h2 class="text-3xl font-extrabold text-primary mb-2">Welcome Back!</h2>
        <p class="text-gray-500 font-medium">Please enter your details to sign in</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-6" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Email Address -->
        <div class="space-y-1">
            <label for="email" class="block text-sm font-bold text-primary/80 ml-1">Email Address</label>
            <div class="relative group">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400 group-focus-within:text-secondary transition-colors">
                    <i class="fas fa-envelope"></i>
                </div>
                <input id="email" 
                       class="block w-full pl-10 pr-4 py-3.5 bg-gray-50 border border-gray-100 rounded-2xl text-primary font-medium focus:ring-2 focus:ring-secondary/20 focus:border-secondary transition-all outline-none input-focus-effect" 
                       type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="name@company.com" />
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-xs font-semibold" />
        </div>

        <!-- Password -->
        <div class="space-y-1">
            <div class="flex justify-between items-center px-1">
                <label for="password" class="block text-sm font-bold text-primary/80">Password</label>
                @if (Route::has('password.request'))
                    <a class="text-xs font-bold text-secondary hover:text-secondary-light transition-colors" href="{{ route('password.request') }}">
                        Forgot?
                    </a>
                @endif
            </div>
            <div class="relative group">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400 group-focus-within:text-secondary transition-colors">
                    <i class="fas fa-lock"></i>
                </div>
                <input id="password" 
                       class="block w-full pl-10 pr-12 py-3.5 bg-gray-50 border border-gray-100 rounded-2xl text-primary font-medium focus:ring-2 focus:ring-secondary/20 focus:border-secondary transition-all outline-none input-focus-effect"
                       type="password" name="password" required placeholder="••••••••" />
                <button type="button" tabindex="-1" onclick="const p=document.getElementById('password');const i=this.querySelector('i');if(p.type==='password'){p.type='text';i.classList.remove('fa-eye');i.classList.add('fa-eye-slash');}else{p.type='password';i.classList.remove('fa-eye-slash');i.classList.add('fa-eye');}" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-secondary transition-colors focus:outline-none">
                    <i class="fas fa-eye"></i>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-xs font-semibold" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between px-1">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" class="w-4 h-4 rounded border-gray-300 text-secondary focus:ring-secondary transition-all cursor-pointer" name="remember">
                <span class="ms-2 text-sm text-gray-600 font-medium select-none text-primary/70">Remember me</span>
            </label>
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full bg-secondary hover:bg-secondary-light text-white font-bold py-4 rounded-2xl shadow-lg hover:shadow-secondary/30 transition-all duration-300 transform hover:-translate-y-1 hover-lift flex items-center justify-center space-x-2">
                <span>Sign In</span>
                <i class="fas fa-arrow-right text-sm"></i>
            </button>
        </div>

        <div class="flex items-center my-4">
            <div class="flex-grow border-t border-gray-200"></div>
            <span class="px-3 text-gray-500 text-sm font-medium">OR</span>
            <div class="flex-grow border-t border-gray-200"></div>
        </div>

        <div>
            <a href="{{ route('google.login') }}" class="w-full flex items-center justify-center space-x-2 bg-white border border-gray-200 text-gray-700 font-bold py-3.5 rounded-2xl hover:bg-gray-50 transition-colors shadow-sm focus:ring-2 focus:ring-gray-200 outline-none">
                <svg viewBox="0 0 24 24" class="w-5 h-5" xmlns="http://www.w3.org/2000/svg"><path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/><path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/><path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/><path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/></svg>
                <span>Continue with Google</span>
            </a>
        </div>

        <div class="text-center pt-4">
            <p class="text-sm text-gray-500 font-medium">
                Don't have an account? 
                <a href="{{ route('register') }}" class="text-secondary font-bold hover:text-secondary-light transition-colors">
                    Register Now
                </a>
            </p>
        </div>
    </form>
</x-app-layout>
