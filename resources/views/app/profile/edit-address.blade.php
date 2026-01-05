@extends('layouts.main.index')

@section('title', 'Edit Address')

@section('content')
    {{-- Banner --}}
    @include('partials.secondary.banner', [
        'class' => 'p-0',
        'title' => 'Edit Address',
        'action_label' => 'Back to Addresses',
        'action_href' => route('profile.addresses.index'),
    ])

    <section class="w-11/12 md:w-5/6 mx-auto my-8">
        <div class="bg-white rounded-lg shadow-md p-6 max-w-2xl">
            <h2 class="text-xl font-bold mb-6">Edit Address: {{ $address->name }}</h2>

            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('profile.addresses.update', $address) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    {{-- Address Name --}}
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Address Name</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $address->name) }}"
                            placeholder="e.g. Home, Office, Mary's Place"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                        <p class="text-xs text-gray-500 mt-1">A label to help you identify this address</p>
                    </div>

                    {{-- Phone --}}
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                        <input type="text" name="phone" id="phone" value="{{ old('phone', $address->phone) }}"
                            placeholder="+234xxxxxxxxxx" maxlength="20"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                        <p class="text-xs text-gray-500 mt-1">Phone number for delivery contact</p>
                    </div>
                </div>

                {{-- Full Address --}}
                <div class="mb-6">
                    <label for="address" class="block text-sm font-medium text-gray-700 mb-2">Full Address</label>
                    <textarea name="address" id="address" rows="4" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Enter your complete shipping address">{{ old('address', $address->address) }}</textarea>
                    <p class="text-xs text-gray-500 mt-1">Include street address, city, state, and any other delivery
                        details</p>
                </div>

                {{-- Default Address --}}
                <div class="flex items-center mb-8">
                    <input type="hidden" name="is_default" value="0">
                    <input type="checkbox" name="is_default" id="is_default" value="1"
                        {{ old('is_default', $address->is_default) ? 'checked' : '' }} class="mr-2">
                    <label for="is_default" class="text-gray-700">Set as default shipping address</label>
                </div>

                <div class="flex justify-end space-x-4">
                    <a href="{{ route('profile.addresses.index') }}"
                        class="px-6 py-2 text-gray-600 border border-gray-300 rounded-md hover:bg-gray-50 transition-colors">
                        Cancel
                    </a>
                    <button type="submit"
                        class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                        Update Address
                    </button>
                </div>
            </form>
        </div>
    </section>
@endsection
