@extends('layouts.dash.index')

@section('title', 'Create Category')

@section('content')
    @include('partials.secondary.banner', [
        'class' => 'p-0',
        'title' => 'Create New Category',
        'action_label' => 'Back to Categories',
        'action_href' => route('admin.category.index'),
        'icon' => 'fa-list',
    ])

    <section
        class="container mx-auto flex flex-col gap-6 rounded-xl border border-slate-200 bg-white p-6 md:p-8 shadow-sm flex-1">
        <h1 class="text-3xl font-bold text-slate-800 mb-6">Create New Category</h1>

        <form action="{{ route('admin.category.store') }}" method="POST" class="space-y-8">
            @csrf

            <div class="space-y-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700 mb-2">Category Name</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required
                        class="block w-full px-4 py-3 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-base">
                    @error('name')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="is_active" class="block text-sm font-medium text-slate-700 mb-2">Status</label>
                    <select name="is_active" id="is_active" required
                        class="block w-full px-4 py-3 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-base">
                        <option value="1" {{ old('is_active') == '1' ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>Inactive</option>
                    </select>
                    @error('is_active')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex justify-end pt-4">
                <button type="submit"
                    class="rounded-lg bg-indigo-600 px-6 py-3 text-white text-base font-medium transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    Create Category
                </button>
            </div>
        </form>
    </section>
@endsection
