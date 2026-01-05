@extends('layouts.auth.index')

@section('title', 'Sign Up')

@section('content')
    <section class="flex flex-1 flex-col gap-6 overflow-auto">
        <!-- Page Header -->
        <header class="flex flex-col gap-2 text-center">
            <h2 class="text-2xl font-bold text-gray-900">Create your account</h2>
            <p class="text-gray-600">Join thousands of happy shoppers today</p>
        </header>

        <!-- Sign Up Form -->
        <form aria-labelledby="signup-form" class="flex flex-col gap-6" method="POST" novalidate>
            @csrf

            <!-- Personal Information -->
            <fieldset class="flex flex-col gap-4">
                <legend class="sr-only">Personal Information</legend>

                <!-- Name Fields -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="flex flex-col gap-2">
                        <label for="first_name" class="text-sm font-medium text-gray-900">
                            First name
                        </label>
                        <input type="text" id="first_name" name="first_name" required
                            class="w-full px-4 py-3 text-sm border border-gray-300 rounded-lg bg-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all duration-200"
                            placeholder="Enter your first name" value="{{ old('first_name') }}" autocomplete="given-name"
                            aria-describedby="first-name-error">
                        @error('first_name')
                            <p id="first-name-error" class="text-sm text-red-600" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-col gap-2">
                        <label for="last_name" class="text-sm font-medium text-gray-900">
                            Last name
                        </label>
                        <input type="text" id="last_name" name="last_name" required
                            class="w-full px-4 py-3 text-sm border border-gray-300 rounded-lg bg-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all duration-200"
                            placeholder="Enter your last name" value="{{ old('last_name') }}" autocomplete="family-name"
                            aria-describedby="last-name-error">
                        @error('last_name')
                            <p id="last-name-error" class="text-sm text-red-600" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                </div>



                <!-- Email -->
                <div class="flex flex-col gap-2">
                    <label for="email" class="text-sm font-medium text-gray-900">
                        Email address
                    </label>
                    <input type="email" id="email" name="email" required
                        class="w-full px-4 py-3 text-sm border border-gray-300 rounded-lg bg-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all duration-200"
                        placeholder="Enter your email address" value="{{ old('email') }}" autocomplete="email"
                        aria-describedby="email-error">
                    @error('email')
                        <p id="email-error" class="text-sm text-red-600" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Phone -->
                <div class="flex flex-col gap-2">
                    <label for="phone" class="text-sm font-medium text-gray-900">
                        Phone number <span class="text-gray-500">(optional)</span>
                    </label>
                    <input type="tel" id="phone" name="phone"
                        class="w-full px-4 py-3 text-sm border border-gray-300 rounded-lg bg-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all duration-200"
                        placeholder="Enter your phone number" value="{{ old('phone') }}" autocomplete="tel"
                        aria-describedby="phone-error">
                    @error('phone')
                        <p id="phone-error" class="text-sm text-red-600" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Role -->
                <input type="hidden" name="role" value="client" />
                {{-- <div class="flex flex-col gap-2">
                    <label for="role" class="text-sm font-medium text-gray-900">
                        Account type
                    </label>

                    <select id="role" name="role" required
                        class="w-full px-4 py-3 text-sm border border-gray-300 rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all duration-200"
                        aria-describedby="role-error">
                        <option value="vendor" {{ old('role') === 'vendor' ? 'selected' : '' }}>Seller</option>
                        <option value="client" {{ old('role') === 'client' ? 'selected' : '' }}>Customer</option>
                    </select>
                    @error('role')
                        <p id="role-error" class="text-sm text-red-600" role="alert">{{ $message }}</p>
                    @enderror
                </div> --}}
            </fieldset>

            <!-- Security Information -->
            <fieldset class="flex flex-col gap-4">
                <legend class="sr-only">Security Information</legend>

                <!-- Password -->
                <div class="flex flex-col gap-2">
                    <label for="password" class="text-sm font-medium text-gray-900">
                        Password
                    </label>
                    <div class="relative">
                        <input type="password" id="password" name="password" required
                            class="w-full px-4 py-3 pr-10 text-sm border border-gray-300 rounded-lg bg-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all duration-200"
                            placeholder="Create a strong password" autocomplete="new-password"
                            aria-describedby="password-help password-error">
                        <button type="button" onclick="togglePassword('password')"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center"
                            aria-label="Toggle password visibility">
                            <i id="password-icon" class="fas fa-eye text-gray-400 hover:text-gray-600 transition-colors"
                                aria-hidden="true"></i>
                        </button>
                    </div>
                    <div id="password-help" class="text-xs text-gray-500">
                        Password must be at least 8 characters long
                    </div>
                    @error('password')
                        <p id="password-error" class="text-sm text-red-600" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div class="flex flex-col gap-2">
                    <label for="password_confirmation" class="text-sm font-medium text-gray-900">
                        Confirm password
                    </label>
                    <div class="relative">
                        <input type="password" id="password_confirmation" name="password_confirmation" required
                            class="w-full px-4 py-3 pr-10 text-sm border border-gray-300 rounded-lg bg-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all duration-200"
                            placeholder="Confirm your password" autocomplete="new-password"
                            aria-describedby="password-confirmation-error">
                        <button type="button" onclick="togglePassword('password_confirmation')"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center"
                            aria-label="Toggle password confirmation visibility">
                            <i id="password_confirmation-icon"
                                class="fas fa-eye text-gray-400 hover:text-gray-600 transition-colors"
                                aria-hidden="true"></i>
                        </button>
                    </div>
                    @error('password_confirmation')
                        <p id="password-confirmation-error" class="text-sm text-red-600" role="alert">
                            {{ $message }}</p>
                    @enderror
                </div>
            </fieldset>

            <!-- Terms and Agreements -->
            <fieldset class="flex flex-col gap-4">
                <legend class="sr-only">Terms and Agreements</legend>

                <div class="flex items-start gap-3">
                    <input type="checkbox" id="terms" name="terms" required
                        class="w-4 h-4 mt-1 border-2 border-gray-300 rounded text-primary-600 focus:ring-primary-500 focus:ring-2 transition-all duration-200">
                    <label for="terms" class="text-sm text-gray-700">
                        I agree to the <a href="{{ route('legal.terms.index') }}"
                            class="text-primary-600 hover:text-primary-500 font-medium">
                            Terms of Service
                        </a>
                        and <a href="{{ route('legal.privacy.index') }}"
                            class="text-primary-600 hover:text-primary-500 font-medium">
                            Privacy Policy
                        </a>
                    </label>
                </div>
                @error('terms')
                    <p class="text-sm text-red-600" role="alert">{{ $message }}</p>
                @enderror

                <div class="flex items-start gap-3">
                    <input type="checkbox" id="marketing" name="marketing"
                        class="w-4 h-4 mt-1 border-2 border-gray-300 rounded text-primary-600 focus:ring-primary-500 focus:ring-2 transition-all duration-200">
                    <label for="marketing" class="text-sm text-gray-700">
                        I would like to receive marketing emails about new products and special offers
                    </label>
                </div>
            </fieldset>

            <!-- Submit Button -->
            <button type="submit"
                class="w-full px-6 py-3 text-white font-semibold bg-linear-to-r from-blue-600 to-blue-700 rounded-lg shadow-md hover:from-blue-700 hover:to-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transform hover:scale-[1.02] transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none">
                <i class="fas fa-user-plus mr-2" aria-hidden="true"></i>
                Create Account
            </button>
        </form>

        <!-- Navigation to Sign Up -->
        <nav class="text-center">
            <p class="text-sm text-gray-600">
                Already have an account?
                <a href="{{ route('auth.signin') }}"
                    class="text-blue-600 hover:text-blue-500 font-medium transition-colors">
                    Sign in here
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
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        // Real-time password confirmation validation
        document.getElementById('password_confirmation').addEventListener('input', function() {
            const password = document.getElementById('password').value;
            const confirmPassword = this.value;

            if (confirmPassword && password !== confirmPassword) {
                this.classList.add('border-danger-300');
                this.classList.remove('border-gray-300');
            } else {
                this.classList.remove('border-danger-300');
                this.classList.add('border-gray-300');
            }
        });
    </script>
@endsection
