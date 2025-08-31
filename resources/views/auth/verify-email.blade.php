<x-guest-layout>
    <x-auth-card>
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-warning-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-envelope-open text-warning-600 text-2xl"></i>
            </div>
            <h1 class="text-2xl font-bold text-gray-900 mb-2">Verify Your Email</h1>
            <p class="text-gray-600">
                We've sent a verification link to your email address. Please check your inbox and click the link to verify your account.
            </p>
        </div>

        @if (session('status') == 'verification-link-sent')
            <div class="mb-6 p-4 bg-success-50 border border-success-200 rounded-lg">
                <div class="flex items-center">
                    <i class="fas fa-check-circle text-success-600 mr-3"></i>
                    <p class="text-success-800 text-sm font-medium">
                        A new verification link has been sent to your email address.
                    </p>
                </div>
            </div>
        @endif

        <div class="space-y-4">
            <!-- Resend Email -->
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="btn-primary w-full py-3 text-lg">
                    <i class="fas fa-paper-plane mr-2"></i>
                    Resend Verification Email
                </button>
            </form>

            <!-- Logout -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-secondary w-full py-3 text-lg">
                    <i class="fas fa-sign-out-alt mr-2"></i>
                    Log Out
                </button>
            </form>
        </div>

        <!-- Help Text -->
        <div class="mt-8 p-4 bg-gray-50 rounded-lg">
            <p class="text-sm text-gray-600 text-center">
                <i class="fas fa-info-circle mr-2"></i>
                Can't find the email? Check your spam folder or try resending the verification link.
            </p>
        </div>
    </x-auth-card>
</x-guest-layout>
