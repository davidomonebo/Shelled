@extends('layouts.auth.index')

@section('title', 'Sign In')

@section('content')
    <section class="flex flex-1 flex-col gap-6 justify-center">
        <!-- Page Header -->
        <header class="flex flex-col gap-2 text-center">
            <h2 class="text-2xl font-bold text-gray-900">Welcome back</h2>
            <p class="text-gray-600">Sign in to continue shopping with us</p>
        </header>

        <!-- Sign In Form -->
        <form aria-labelledby="signin-form" class="flex flex-col gap-6" method="POST" novalidate>
            @csrf

            <!-- Email Field -->
            <div class="flex flex-col gap-2">
                <label for="email" class="text-sm font-medium text-gray-900">
                    Email address
                </label>
                <input type="email" id="email" name="email" required
                    class="w-full px-4 py-3 text-sm border border-gray-300 rounded-lg bg-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all duration-200"
                    placeholder="Enter your email address" autocomplete="email" aria-describedby="email-error">
                @error('email')
                    <p id="email-error" class="text-sm text-red-600" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password Field -->
            <div class="flex flex-col gap-2">
                <label for="password" class="text-sm font-medium text-gray-900">
                    Password
                </label>
                <div class="relative">
                    <input type="password" id="password" name="password" required
                        class="w-full px-4 py-3 pr-10 text-sm border border-gray-300 rounded-lg bg-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all duration-200"
                        placeholder="Enter your password" autocomplete="current-password" aria-describedby="password-error">
                    <button type="button" onclick="togglePassword('password')"
                        class="absolute inset-y-0 right-0 flex items-center pr-3" aria-label="Toggle password visibility">
                        <i id="password-icon" class="text-gray-400 transition-colors fas fa-eye hover:text-gray-600"
                            aria-hidden="true"></i>
                    </button>
                </div>
                @error('password')
                    <p id="password-error" class="text-sm text-red-600" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <!-- Form Options -->
            <div class="flex items-center justify-between gap-4">
                <div class="flex items-center gap-2">
                    <input type="checkbox" id="remember" name="remember"
                        class="w-4 h-4 border-2 border-gray-300 rounded text-primary-600 focus:ring-primary-500 focus:ring-2 transition-all duration-200">
                    <label for="remember" class="text-sm text-gray-700">
                        Remember me for 30 days
                    </label>
                </div>
                <nav>
                    {{-- <a href="{{ route('password.request') }}" --}}
                    <a href="#" class="text-sm font-medium transition-colors text-primary-600 hover:text-primary-500">
                        Forgot password?
                    </a>
                </nav>
            </div>

            <!-- Submit Button -->
            <button type="submit"
                class="w-full px-6 py-3 text-white font-semibold bg-linear-to-r from-blue-600 to-blue-700 rounded-lg shadow-md hover:from-blue-700 hover:to-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transform hover:scale-[1.02] transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none">
                <i class="fas fa-sign-in-alt" aria-hidden="true"></i>
                Sign In
            </button>
        </form>

        <!-- Navigation to Sign Up -->
        <nav class="text-center">
            <p class="text-sm text-gray-600">
                Don't have an account?
                <a href="{{ route('auth.signup') }}"
                    class="font-medium transition-colors text-primary-600 hover:text-primary-500">
                    Create a free account
                </a>
            </p>
        </nav>

    </section>
@endsection

@section('script')
    <script>
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const icon = document.getElementById(fieldId + '-icon');

            if (field.type === 'password') {
                field.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                field.type = 'password';
                icon.classList.add('fa-eye');
                icon.classList.remove('fa-eye-slash');
            }
        }
    </script>
@endsection
