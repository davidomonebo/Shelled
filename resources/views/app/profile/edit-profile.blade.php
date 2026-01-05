@extends('layouts.main.index')

@section('title', 'Edit Profile')

@section('content')
    {{-- Hero Section --}}
    <div class="relative bg-linear-to-br from-blue-600 via-indigo-600 to-purple-600 text-white overflow-hidden">
        <div class="absolute inset-0 bg-black opacity-20"></div>
        <div class="relative container mx-auto px-6 py-16">
            <div class="flex flex-col md:flex-row items-center justify-between">
                <div class="mb-8 md:mb-0">
                    <h1 class="text-4xl md:text-5xl font-bold mb-4" tabindex="0">Edit Profile</h1>
                    <p class="text-xl opacity-90" tabindex="0">Keep your account information up to date</p>
                </div>
                <div class="flex-none">
                    <div class="w-20 h-20 bg-white bg-opacity-20 rounded-2xl flex items-center justify-center">
                        <i class="fas fa-user-edit text-4xl text-white"></i>
                    </div>
                </div>
            </div>
        </div>
        <svg class="absolute bottom-0 left-0 w-full" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
            <path fill="#ffffff" fill-opacity="1"
                d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,138.7C960,139,1056,117,1152,106.7C1248,96,1344,96,1392,96L1440,96V320H1392C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320H0V96Z">
            </path>
        </svg>
    </div>

    <section class="container mx-auto px-6 -mt-8 relative z-10">
        {{-- Breadcrumbs --}}
        <div class="mb-6">
            <nav class="flex items-center space-x-2 text-sm text-gray-600" aria-label="Breadcrumb">
                <a href="{{ route('profile.overview') }}" class="hover:text-indigo-600 transition-colors">
                    <i class="fas fa-home mr-1"></i>
                    Profile Overview
                </a>
                <i class="fas fa-chevron-right text-gray-400"></i>
                <span class="text-indigo-600 font-medium">Edit Profile</span>
            </nav>
        </div>

        {{-- Success/Error Messages --}}
        @if (session('success'))
            <div class="bg-emerald-50 border-l-4 border-emerald-400 p-4 mb-6 rounded-r-lg" role="alert">
                <div class="flex items-center">
                    <div class="flex-none">
                        <i class="fas fa-check-circle text-emerald-400 text-lg"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-emerald-700 font-medium">{{ session('success') }}</p>
                    </div>
                </div>
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-50 border-l-4 border-red-400 p-4 mb-6 rounded-r-lg" role="alert"
                aria-labelledby="error-heading">
                <div class="flex items-center">
                    <div class="flex-none">
                        <i class="fas fa-exclamation-triangle text-red-400 text-lg"></i>
                    </div>
                    <div class="ml-3">
                        <h3 id="error-heading" class="text-sm font-medium text-red-800">Please correct the following errors:
                        </h3>
                        <div class="mt-2 text-sm text-red-700">
                            <ul role="list" class="list-disc list-inside space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- Form Card --}}
        <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100" role="region"
            aria-labelledby="form-heading">

            <form action="{{ route('profile.update') }}" method="POST" class="space-y-8" role="form"
                aria-labelledby="personal-info">
                @csrf
                @method('PUT')

                <div class="space-y-6">
                    <div class="border-b border-gray-200 pb-4">
                        <h2 id="personal-info" class="text-2xl font-bold text-gray-900 mb-2">Personal Information</h2>
                        <p class="text-gray-600">Update your basic account details</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- First Name --}}
                        <div class="space-y-2">
                            <label for="first_name" class="block text-sm font-semibold text-gray-700" id="first-name-label">
                                <i class="fas fa-user mr-1 text-indigo-600"></i>
                                First Name <span class="text-red-500" aria-label="required">*</span>
                            </label>
                            <input type="text" name="first_name" id="first_name"
                                value="{{ old('first_name', $user->first_name) }}"
                                class="block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-base transition-all duration-200"
                                required aria-labelledby="first-name-label" aria-describedby="first-name-help">
                            <p id="first-name-help" class="text-xs text-gray-500">Enter your first name as it appears on
                                your ID</p>
                            @error('first_name')
                                <p class="mt-1 text-sm text-red-600 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Last Name --}}
                        <div class="space-y-2">
                            <label for="last_name" class="block text-sm font-semibold text-gray-700" id="last-name-label">
                                <i class="fas fa-user mr-1 text-indigo-600"></i>
                                Last Name <span class="text-red-500" aria-label="required">*</span>
                            </label>
                            <input type="text" name="last_name" id="last_name"
                                value="{{ old('last_name', $user->last_name) }}"
                                class="block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-base transition-all duration-200"
                                required aria-labelledby="last-name-label" aria-describedby="last-name-help">
                            <p id="last-name-help" class="text-xs text-gray-500">Enter your last name or surname</p>
                            @error('last_name')
                                <p class="mt-1 text-sm text-red-600 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div class="space-y-2">
                            <label for="email" class="block text-sm font-semibold text-gray-700" id="email-label">
                                <i class="fas fa-envelope mr-1 text-indigo-600"></i>
                                Email Address <span class="text-red-500" aria-label="required">*</span>
                            </label>
                            <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}"
                                class="block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-base transition-all duration-200"
                                required aria-labelledby="email-label" aria-describedby="email-help">
                            <p id="email-help" class="text-xs text-gray-500">This email will be used for account
                                notifications</p>
                            @error('email')
                                <p class="mt-1 text-sm text-red-600 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Phone --}}
                        <div class="space-y-2">
                            <label for="phone" class="block text-sm font-semibold text-gray-700" id="phone-label">
                                <i class="fas fa-phone mr-1 text-indigo-600"></i>
                                Phone Number
                            </label>
                            <input type="tel" name="phone" id="phone"
                                value="{{ old('phone', $user->phone) }}"
                                class="block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-base transition-all duration-200"
                                aria-labelledby="phone-label" aria-describedby="phone-help">
                            <p id="phone-help" class="text-xs text-gray-500">Optional: +1234567890 format preferred</p>
                            @error('phone')
                                <p class="mt-1 text-sm text-red-600 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Form Actions --}}
                <div
                    class="flex flex-col sm:flex-row justify-end items-center space-y-4 sm:space-y-0 sm:space-x-4 pt-6 border-t border-gray-200">
                    <a href="{{ route('profile.overview') }}"
                        class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-3 border border-gray-300 rounded-xl shadow-sm text-base font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all duration-200">
                        <i class="fas fa-times mr-2"></i>
                        Cancel
                    </a>
                    <button type="submit"
                        class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-3 border border-transparent rounded-xl shadow-sm text-base font-medium text-white bg-linear-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all duration-200 transform hover:scale-105">
                        <i class="fas fa-save mr-2"></i>
                        Update Profile
                    </button>
                </div>
            </form>
        </div>
    </section>
@endsection
