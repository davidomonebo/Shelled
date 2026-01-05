@extends('layouts.main.index')

@section('title', 'Manage Addresses')

@section('content')
    {{-- Banner --}}
    @include('partials.secondary.banner', [
        'class' => 'p-0',
        'title' => 'Manage Addresses',
        'action_label' => 'Back to Profile',
        'action_href' => route('profile.overview'),
    ])

    <section class="w-11/12 md:w-5/6 mx-auto my-8">
        {{-- Add New Address Button --}}
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold">Your Addresses</h2>
            <a href="{{ route('profile.addresses.create') }}"
                class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition-colors">
                <i class="fas fa-plus mr-2"></i>Add New Address
            </a>
        </div>

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if ($addresses->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($addresses as $address)
                    <div class="bg-white rounded-lg shadow-md p-6 {{ $address->is_default ? 'ring-2 ring-blue-500' : '' }}">
                        @if ($address->is_default)
                            <div class="flex justify-between items-start mb-4">
                                <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">Default</span>
                            </div>
                        @endif

                        <h3 class="font-semibold text-lg mb-2">{{ $address->name }}</h3>
                        <p class="text-gray-600 text-sm mb-2">{{ $address->address }}</p>
                        <p class="text-gray-600 text-sm mb-4">{{ $address->phone }}</p>

                        <div class="flex space-x-2">
                            <a href="{{ route('profile.addresses.edit', $address) }}"
                                class="px-3 py-1 text-sm bg-blue-100 text-blue-700 rounded hover:bg-blue-200 transition-colors">
                                <i class="fas fa-edit mr-1"></i>Edit
                            </a>
                            <form action="{{ route('profile.addresses.destroy', $address) }}" method="POST" class="inline"
                                onsubmit="return confirm('Are you sure you want to delete this address?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="px-3 py-1 text-sm bg-red-100 text-red-700 rounded hover:bg-red-200 transition-colors">
                                    <i class="fas fa-trash mr-1"></i>Delete
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-lg shadow-md p-12 text-center">
                <i class="fas fa-map-marker-alt text-gray-300 text-6xl mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-600 mb-2">No addresses found</h3>
                <p class="text-gray-500 mb-6">You haven't added any addresses yet. Add your first address to make checkout
                    easier.</p>
                <a href="{{ route('profile.addresses.create') }}"
                    class="px-6 py-3 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                    Add Your First Address
                </a>
            </div>
        @endif
    </section>

    {{-- Inline Address Creation Modal --}}
    <div id="addressModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-md w-full p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold">Add New Address</h3>
                    <button onclick="closeModal()" class="text-gray-500 hover:text-gray-700">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <form id="addressForm" action="{{ route('profile.addresses.store') }}" method="POST">
                    @csrf

                    <div class="space-y-4">
                        <div>
                            <label for="modal_name" class="block text-sm font-medium text-gray-700 mb-1">Address
                                Name</label>
                            <input type="text" name="name" id="modal_name" placeholder="e.g. Home, Office" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>

                        <div>
                            <label for="modal_address" class="block text-sm font-medium text-gray-700 mb-1">Full
                                Address</label>
                            <textarea name="address" id="modal_address" rows="3" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                placeholder="Enter your complete address"></textarea>
                        </div>

                        <div>
                            <label for="modal_phone" class="block text-sm font-medium text-gray-700 mb-1">Phone
                                Number</label>
                            <input type="text" name="phone" id="modal_phone" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>

                        <div class="flex items-center">
                            <input type="checkbox" name="is_default" id="modal_is_default" class="mr-2">
                            <label for="modal_is_default" class="text-sm text-gray-700">Set as default address</label>
                        </div>
                    </div>

                    <div class="flex justify-end space-x-3 mt-6">
                        <button type="button" onclick="closeModal()"
                            class="px-4 py-2 text-gray-600 border border-gray-300 rounded-md hover:bg-gray-50 transition-colors">
                            Cancel
                        </button>
                        <button type="submit"
                            class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition-colors">
                            Add Address
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @if (request()->has('modal'))
        <script>
            document.getElementById('addressModal').classList.remove('hidden');
        </script>
    @endif
@endsection

@section('script')
    <script>
        function openModal() {
            document.getElementById('addressModal').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('addressModal').classList.add('hidden');
        }

        // Close modal when clicking outside
        document.getElementById('addressModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });
    </script>
@endsection
