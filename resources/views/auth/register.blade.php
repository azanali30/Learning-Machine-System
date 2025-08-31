<x-guest-layout>
    <x-auth-card>
        <!-- Header -->
        <div class="text-center mb-8 animate-fade-in">
            <div class="w-20 h-20 bg-gradient-to-br from-green-500 to-blue-600 rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-2xl">
                <i class="fas fa-user-plus text-white text-3xl"></i>
            </div>
            <h1 class="text-3xl font-bold text-gradient bg-gradient-to-r from-green-600 to-blue-600 bg-clip-text text-transparent mb-2">Create Account</h1>
            <p class="text-gray-600 text-lg">Join EduManage Pro and start your educational journey</p>
        </div>

        <!-- Validation Errors -->
        <x-auth-validation-errors class="mb-6" :errors="$errors" />

        <form method="POST" action="{{ route('register') }}" class="space-y-6">
            @csrf

            <!-- Name -->
            <div>
                <label for="name" class="form-label">
                    <i class="fas fa-user mr-2 text-gray-400"></i>
                    Full Name
                </label>
                <input id="name" 
                       class="form-input" 
                       type="text" 
                       name="name" 
                       value="{{ old('name') }}"
                       placeholder="Enter your full name"
                       required 
                       autofocus 
                       autocomplete="name">
                @error('name')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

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
                       autocomplete="username">
                @error('email')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <!-- Role Selection -->
            <div>
                <label for="role" class="form-label">
                    <i class="fas fa-user-tag mr-2 text-gray-400"></i>
                    Account Type
                </label>
                <select id="role" name="role" class="form-input" required>
                    <option value="">Select your role</option>
                    <option value="student" {{ old('role') == 'student' ? 'selected' : '' }}>Student</option>
                    <option value="teacher" {{ old('role') == 'teacher' ? 'selected' : '' }}>Teacher</option>
                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Administrator</option>
                </select>
                @error('role')
                    <p class="form-error">{{ $message }}</p>
                @enderror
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
                           placeholder="Create a strong password"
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
                    Confirm Password
                </label>
                <div class="relative">
                    <input id="password_confirmation" 
                           class="form-input pr-12" 
                           type="password" 
                           name="password_confirmation"
                           placeholder="Confirm your password"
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

            <!-- Terms and Conditions -->
            <div class="flex items-start">
                <input type="checkbox" 
                       name="terms" 
                       id="terms"
                       class="w-4 h-4 text-primary-600 bg-gray-100 border-gray-300 rounded focus:ring-primary-500 focus:ring-2 mt-1"
                       required>
                <label for="terms" class="ml-3 text-sm text-gray-600">
                    I agree to the 
                    <a href="#" class="text-primary-600 hover:text-primary-800 font-medium">Terms of Service</a> 
                    and 
                    <a href="#" class="text-primary-600 hover:text-primary-800 font-medium">Privacy Policy</a>
                </label>
            </div>

            <!-- Submit Button -->
            <div>
                <button type="submit" class="btn-primary w-full py-3 text-lg">
                    <i class="fas fa-user-plus mr-2"></i>
                    Create Account
                </button>
            </div>

            <!-- Login Link -->
            <div class="text-center pt-6 border-t border-gray-200">
                <p class="text-sm text-gray-600">
                    Already have an account?
                    <a href="{{ route('login') }}" class="text-primary-600 hover:text-primary-800 font-medium ml-1">
                        Sign in here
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
