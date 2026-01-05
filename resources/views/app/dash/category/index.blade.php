@extends('layouts.dash.index')

@section('title', 'Manage Categories')

@section('content')
    @include('partials.secondary.banner', [
        'class' => 'p-0',
        'title' => 'Manage Categories',
        'action_label' => 'Create New Category',
        'action_href' => route('admin.category.create'),
        'icon' => 'fa-plus',
    ])

    <section class="container mx-auto flex flex-col gap-6 px-4 py-8">
        <header class="flex flex-col items-center justify-between gap-4 sm:flex-row">
            <h2 class="text-2xl font-bold text-slate-800">All Categories</h2>

            <form action="{{ route('admin.category.index') }}" method="GET" class="flex items-center gap-2">
                <input type="search" name="q" placeholder="Search categories..."
                    class="h-10 rounded border border-slate-300 px-3 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    value="{{ request('q') }}">
                <button type="submit"
                    class="h-10 rounded bg-indigo-600 px-4 font-semibold text-white hover:bg-indigo-700">
                    Search
                </button>
            </form>
        </header>

        @if ($categories->isEmpty())
            <div class="rounded-xl border border-slate-200 bg-white py-10 text-center shadow-sm">
                <p class="text-lg text-slate-600">No categories found.</p>
                <a href="{{ route('admin.category.create') }}"
                    class="mt-4 inline-block rounded-lg bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700">
                    Create Category
                </a>
            </div>
        @else
            <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">ID
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Name
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">
                                Active</th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">
                                Created At</th>
                            <th scope="col"
                                class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-slate-500">
                                Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white">
                        @foreach ($categories as $category)
                            <tr class="transition-colors duration-150 hover:bg-slate-50">
                                <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-slate-800">
                                    {{ $category->id }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-500">{{ $category->name }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-500">
                                    <span
                                        class="inline-flex rounded-full px-2 text-xs font-semibold leading-5 {{ $category->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $category->is_active ? 'Yes' : 'No' }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-500">
                                    {{ $category->created_at->format('M d, Y') }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-medium">
                                    <a href="{{ route('admin.category.show', $category) }}"
                                        class="mr-3 text-indigo-600 hover:text-indigo-900">View</a>
                                    <a href="{{ route('admin.category.edit', $category) }}"
                                        class="mr-3 text-blue-600 hover:text-blue-900">Edit</a>
                                    <form action="{{ route('admin.category.destroy', $category) }}" method="POST"
                                        class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900"
                                            onclick="return confirm('Are you sure you want to {{ $category->is_active ? 'deactivate' : 'activate' }} this category?')">{{ $category->is_active ? 'Deactivate' : 'Activate' }}</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $categories->links() }}
            </div>
        @endif
    </section>
@endsection
