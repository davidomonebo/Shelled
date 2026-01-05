@extends('layouts.dash.index')

@section('title', 'Category Details')

@section('content')
    @include('partials.secondary.banner', [
        'title' => 'Category: ' . $category->name,
        'action_label' => 'Back to Categories',
        'action_href' => route('admin.category.index'),
    ])

    <section class="container mx-auto px-4 py-8 flex flex-col gap-6 bg-white p-6 rounded-lg border border-gray-100">
        <h2 class="text-2xl font-bold text-gray-900">Category Information</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <p class="text-gray-600 font-semibold">ID:</p>
                <p class="text-gray-900">{{ $category->id }}</p>
            </div>
            <div>
                <p class="text-gray-600 font-semibold">Name:</p>
                <p class="text-gray-900">{{ $category->name }}</p>
            </div>
            <div>
                <p class="text-gray-600 font-semibold">Active:</p>
                <p class="text-gray-900">
                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $category->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ $category->is_active ? 'Yes' : 'No' }}
                    </span>
                </p>
            </div>
            <div>
                <p class="text-gray-600 font-semibold">Created At:</p>
                <p class="text-gray-900">{{ $category->created_at->format('M d, Y H:i') }}</p>
            </div>
            <div>
                <p class="text-gray-600 font-semibold">Updated At:</p>
                <p class="text-gray-900">{{ $category->updated_at->format('M d, Y H:i') }}</p>
            </div>
        </div>

        <div class="mt-4 flex gap-4">
            <a href="{{ route('admin.category.edit', $category) }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                Edit Category
            </a>
            <form action="{{ route('admin.category.destroy', $category) }}" method="POST" onsubmit="return confirm('Are you sure you want to {{ $category->is_active ? 'deactivate' : 'activate' }} this category?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                    {{ $category->is_active ? 'Deactivate Category' : 'Activate Category' }}
                </button>
            </form>
        </div>
    </section>
@endsection
