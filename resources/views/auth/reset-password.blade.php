<x-guest-layout>
    <x-auth-card>
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold text-gray-900 mb-2">Reset Password</h1>
            <p class="text-gray-600">Enter your new password below</p>
        </div>

        <!-- Validation Errors -->
        <x-auth-validation-errors class="mb-6" :errors="$errors" />

        <form method="POST" action="{{ route('password.store') }}" class="space-y-6">
            @csrf

            <!-- Password Reset Token -->
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <!-- Email Address -->
            <div>
                <label for="email" class="form-label">
                    <i class="fas fa-envelope mr-2 text-gray-400"></i>
                    Email Address
                </label>
                <input id="email" 
                       class="form-input bg-gray-50" 
                       type="email" 
                       name="email" 
                       value="{{ old('email', $request->email) }}"
                       readonly
                       required 
                       autocomplete="username">
                @error('email')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="form-label">
                    <i class="fas fa-lock mr-2 text-gray-400"></i>
                    New Password
                </label>
                <div class="relative">
                    <input id="password" 
                           class="form-input pr-12" 
                           type="password" 
                           name="password"
                           placeholder="Enter your new password"
                           required 
                           autocomplete="new-password">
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

            <!-- Confirm Password -->
            <div>
                <label for="password_confirmation" class="form-label">
                    <i class="fas fa-lock mr-2 text-gray-400"></i>
                    Confirm New Password
                </label>
                <div class="relative">
                    <input id="password_confirmation" 
                           class="form-input pr-12" 
                           type="password" 
                           name="password_confirmation"
                           placeholder="Confirm your new password"
                           required 
                           autocomplete="new-password">
                    <button type="button" 
                            onclick="togglePassword('password_confirmation', 'confirm-password-icon')"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                        <i id="confirm-password-icon" class="fas fa-eye"></i>
                    </button>
                </div>
                @error('password_confirmation')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Button -->
            <div>
                <button type="submit" class="btn-primary w-full py-3 text-lg">
                    <i class="fas fa-key mr-2"></i>
                    Reset Password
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
