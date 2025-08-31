<x-guest-layout>
    <x-auth-card>
        <!-- Header -->
        <div class="text-center mb-8 animate-fade-in">
            <div class="w-20 h-20 bg-gradient-to-br from-blue-500 to-purple-600 rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-2xl">
                <i class="fas fa-graduation-cap text-white text-3xl"></i>
            </div>
            <h1 class="text-3xl font-bold text-gradient bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent mb-2">Welcome Back!</h1>
            <p class="text-gray-600 text-lg">Sign in to your EduManage Pro account</p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-6" :status="session('status')" />

        <!-- Validation Errors -->
        <x-auth-validation-errors class="mb-6" :errors="$errors" />

        <form method="POST" action="{{ route('login') }}" class="space-y-6">
            @csrf

            <!-- Email Address -->
            <div class="animate-slide-up">
                <label for="email" class="form-label">
                    <i class="fas fa-envelope mr-2 text-blue-500"></i>
                    Email Address
                </label>
                <input id="email"
                       class="form-input transition-all duration-300 focus:scale-105"
                       type="email"
                       name="email"
                       value="{{ old('email') }}"
                       placeholder="Enter your email address"
                       required
                       autofocus>
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="form-label">
                    <i class="fas fa-lock mr-2 text-gray-400"></i>
                    Password
                </label>
                <div class="relative">
                    <input id="password" 
                           class="form-input pr-12" 
                           type="password" 
                           name="password"
                           placeholder="Enter your password"
                           required>
                    <button type="button" 
                            onclick="togglePassword()"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                        <i id="password-icon" class="fas fa-eye"></i>
                    </button>
                </div>
            </div>

            <!-- Remember Me & Forgot Password -->
            <div class="flex items-center justify-between">
                <label class="flex items-center">
                    <input type="checkbox" 
                           name="remember" 
                           class="w-4 h-4 text-primary-600 bg-gray-100 border-gray-300 rounded focus:ring-primary-500 focus:ring-2">
                    <span class="ml-2 text-sm text-gray-600">Remember me</span>
                </label>

                @if (Route::has('password.request'))
                    <a class="text-sm text-primary-600 hover:text-primary-800 font-medium" 
                       href="{{ route('password.request') }}">
                        Forgot password?
                    </a>
                @endif
            </div>

            <!-- Submit Button -->
            <div>
                <button type="submit" class="btn-primary w-full py-3 text-lg">
                    <i class="fas fa-sign-in-alt mr-2"></i>
                    Sign In
                </button>   
            </div>
        </form>
    </x-auth-card>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const passwordIcon = document.getElementById('password-icon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                passwordIcon.classList.remove('fa-eye');
                passwordIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                passwordIcon.classList.remove('fa-eye-slash');
                passwordIcon.classList.add('fa-eye');
            }
        }
    </script>
</x-guest-layout>
