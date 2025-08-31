<x-guest-layout>
    <x-auth-card>
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-shield-alt text-primary-600 text-2xl"></i>
            </div>
            <h1 class="text-2xl font-bold text-gray-900 mb-2">Confirm Password</h1>
            <p class="text-gray-600">
                This is a secure area. Please confirm your password to continue.
            </p>
        </div>

        <!-- Validation Errors -->
        <x-auth-validation-errors class="mb-6" :errors="$errors" />

        <form method="POST" action="{{ route('password.confirm') }}" class="space-y-6">
            @csrf

            <!-- Password -->
            <div>
                <label for="password" class="form-label">
                    <i class="fas fa-lock mr-2 text-gray-400"></i>
                    Current Password
                </label>
                <div class="relative">
                    <input id="password" 
                           class="form-input pr-12" 
                           type="password" 
                           name="password"
                           placeholder="Enter your current password"
                           required 
                           autocomplete="current-password"
                           autofocus>
                    <button type="button" 
                            onclick="togglePassword('password', 'password-icon')"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                        <i id="password-icon" class="fas fa-eye"></i>
                    </button>
                </div>
                @error('password')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Button -->
            <div>
                <button type="submit" class="btn-primary w-full py-3 text-lg">
                    <i class="fas fa-check mr-2"></i>
                    Confirm Password
                </button>
            </div>

            <!-- Cancel -->
            <div class="text-center pt-6 border-t border-gray-200">
                <a href="{{ url()->previous() }}" class="text-primary-600 hover:text-primary-800 font-medium">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Go Back
                </a>
            </div>
        </form>
    </x-auth-card>

    <script>
        function togglePassword(inputId, iconId) {
            const passwordInput = document.getElementById(inputId);
            const passwordIcon = document.getElementById(iconId);
            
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
