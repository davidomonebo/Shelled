@extends('layouts.dash.index')

@section('title', 'Edit Legal Page')

@section('content')
    @include('partials.secondary.banner', [
        'class' => 'p-0',
        'title' => 'Edit Legal Page: ' . $legal->title,
        'action_label' => 'Back to Legal Pages',
        'action_href' => route('admin.legal.index'),
        'icon' => 'fa-list',
    ])

    <section
        class="container mx-auto flex flex-col gap-6 rounded-xl border border-slate-200 bg-white p-6 px-4 py-8 shadow-sm">
        @if ($errors->any())
            <div class="rounded border border-red-400 bg-red-100 px-4 py-3 text-red-700">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <h2 class="text-2xl font-bold text-slate-800">Edit Legal Page</h2>
        <form action="{{ route('admin.legal.update', $legal) }}" method="POST" class="flex flex-col gap-4">
            @csrf
            @method('PUT')

            <div>
                <label for="slug" class="block text-sm font-medium text-slate-700 mb-2">Slug</label>
                <input type="text" name="slug" id="slug" value="{{ old('slug', $legal->slug) }}" required
                    class="block w-full px-4 py-3 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-base"
                    placeholder="e.g., faq, terms">
                <p class="mt-1 text-sm text-slate-500">Unique identifier for the page</p>
                @error('slug')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="title" class="block text-sm font-medium text-slate-700 mb-2">Title</label>
                <input type="text" name="title" id="title" value="{{ old('title', $legal->title) }}" required
                    class="block w-full px-4 py-3 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-base"
                    placeholder="e.g., Frequently Asked Questions">
                @error('title')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="content" class="block text-sm font-medium text-slate-700 mb-2">Content</label>
                <textarea name="content" id="content" rows="15" required
                    class="block w-full px-4 py-3 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-base"
                    placeholder="Enter the page content as plain text or HTML">{{ old('content', $legal->content) }}</textarea>
                <p class="mt-1 text-sm text-slate-500">You can enter plain text or HTML for formatted content</p>
                @error('content')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="active" class="flex items-center">
                    <input type="checkbox" name="active" id="active" value="1"
                        {{ old('active', $legal->active) ? 'checked' : '' }}
                        class="rounded border-slate-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <span class="ml-2 text-sm font-medium text-slate-700">Active</span>
                </label>
            </div>

            <div class="flex justify-end">
                <button type="submit"
                    class="rounded-lg bg-indigo-600 px-4 py-2 text-white transition-colors hover:bg-indigo-700">
                    Update Legal Page
                </button>
            </div>
        </form>
    </section>
@endsection
