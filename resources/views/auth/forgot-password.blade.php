<x-guest-layout>
    <x-auth-card>
        <!-- Header -->
        <div class="text-center mb-8 animate-fade-in">
            <div class="w-20 h-20 bg-gradient-to-br from-orange-500 to-red-600 rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-2xl">
                <i class="fas fa-key text-white text-3xl"></i>
            </div>
            <h1 class="text-3xl font-bold text-gradient bg-gradient-to-r from-orange-600 to-red-600 bg-clip-text text-transparent mb-2">Forgot Password?</h1>
            <p class="text-gray-600 text-lg">
                No problem! Enter your email address and we'll send you a password reset link.
            </p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-6" :status="session('status')" />

        <!-- Validation Errors -->
        <x-auth-validation-errors class="mb-6" :errors="$errors" />

        <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
            @csrf

            <!-- Email Address -->
            <div>
                <label for="email" class="form-label">
                    <i class="fas fa-envelope mr-2 text-gray-400"></i>
                    Email Address
                </label>
                <input id="email" 
                       class="form-input" 
                       type="email" 
                       name="email" 
                       value="{{ old('email') }}"
                       placeholder="Enter your email address"
                       required 
                       autofocus>
                @error('email')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Button -->
            <div>
                <button type="submit" class="btn-primary w-full py-3 text-lg">
                    <i class="fas fa-paper-plane mr-2"></i>
                    Send Reset Link
                </button>
            </div>

            <!-- Back to Login -->
            <div class="text-center pt-6 border-t border-gray-200">
                <p class="text-sm text-gray-600">
                    Remember your password?
                    <a href="{{ route('login') }}" class="text-primary-600 hover:text-primary-800 font-medium ml-1">
                        Back to login
                    </a>
                </p>
            </div>
        </form>
    </x-auth-card>
</x-guest-layout>
