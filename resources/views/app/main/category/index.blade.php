@extends('layouts.main.index')

@section('title', 'Categories')

@section('content')
    <section class="container mx-auto px-4 py-8">
        <header class="mb-8 text-center">
            <h1 class="text-4xl font-bold text-gray-900 mb-2">Product Categories</h1>
            <p class="text-lg text-gray-600">Browse our wide range of categories</p>
        </header>

        <form action="{{ route('main.category.index') }}" method="GET" class="mb-8 max-w-xl mx-auto">
            <div
                class="flex items-center border border-gray-300 rounded-lg shadow-sm focus-within:ring-2 focus-within:ring-blue-500">
                <input type="search" name="q" placeholder="Search categories..."
                    class="w-full px-4 py-2 text-gray-700 rounded-l-lg focus:outline-none border-none"
                    value="{{ request('q') }}">
                <button type="submit"
                    class="px-4 py-2 bg-blue-600 text-white rounded-r-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    Search
                </button>
            </div>
        </form>

        @if ($categories->isEmpty())
            <div class="text-center py-10">
                <p class="text-gray-600 text-lg">No categories found matching your search.</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach ($categories as $category)
                    <a href="{{ route('main.category.detail', ['id' => $category->id]) }}"
                        class="block bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300 ease-in-out transform hover:-translate-y-1">
                        <div class="p-6 text-center">
                            <i class="fas fa-tag text-5xl text-blue-500 mb-4"></i> {{-- Placeholder icon --}}
                            <h2 class="text-xl font-semibold text-gray-800">{{ $category->name }}</h2>
                            <p class="text-gray-500 text-sm mt-2">{{ $category->products->count() }} products</p>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </section>
@endsection
