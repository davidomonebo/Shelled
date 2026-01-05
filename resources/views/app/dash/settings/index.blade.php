@extends('layouts.dash.index')

@section('title', 'Settings')

@section('content')
    @include('partials.secondary.banner', [
        'class' => 'p-0',
        'title' => 'Settings',
        'action_href' => route('admin.settings.create'),
        'action_label' => 'Add New Setting',
        'icon' => 'fa-plus',
    ])

    <section class="container mx-auto flex flex-col gap-6 px-4 py-8">
        @if (session('success'))
            <div class="rounded-lg border border-green-400 bg-green-100 px-4 py-3 text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if ($socialMedia->isEmpty())
            <div class="rounded-xl border border-slate-200 bg-white py-10 text-center shadow-sm">
                <p class="text-lg text-slate-600">No social media settings found.</p>
                <a href="{{ route('admin.settings.create') }}"
                    class="mt-4 inline-block rounded-lg bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700">
                    Add Social Media
                </a>
            </div>
        @else
            <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-6 py-4">
                    <h2 class="text-2xl font-bold text-slate-800">Social Media & Contact Settings</h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">
                                    Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">
                                    Type</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">
                                    URL</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">
                                    Icon</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">
                                    Color</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">
                                    Active</th>
                                <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-slate-500">
                                    Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 bg-white">
                            @foreach ($socialMedia as $media)
                                <tr class="transition-colors duration-150 hover:bg-slate-50">
                                    <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-slate-800">
                                        {{ $media->name }}</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm capitalize text-slate-500">
                                        {{ $media->type }}</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-500">
                                        @if ($media->url)
                                            <a href="{{ $media->url }}" target="_blank"
                                                class="text-indigo-600 hover:underline">{{ $media->url }}</a>
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-500">
                                        {{ $media->icon ?? 'N/A' }}</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-500">
                                        @if ($media->color)
                                            <div class="flex items-center">
                                                <div class="h-4 w-4 rounded border"
                                                    style="background-color: {{ $media->color }}"></div>
                                                <span class="ml-2">{{ $media->color }}</span>
                                            </div>
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-500">
                                        <span
                                            class="inline-flex rounded-full px-2 text-xs font-semibold leading-5 {{ $media->active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                            {{ $media->active ? 'Yes' : 'No' }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-medium">
                                        <a href="{{ route('admin.settings.show', $media) }}"
                                            class="mr-3 text-indigo-600 hover:text-indigo-900">View</a>
                                        <a href="{{ route('admin.settings.edit', $media) }}"
                                            class="mr-3 text-blue-600 hover:text-blue-900">Edit</a>
                                        <form action="{{ route('admin.settings.destroy', $media) }}" method="POST"
                                            class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900"
                                                onclick="return confirm('Are you sure you want to delete this setting?')">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="border-t border-slate-200 px-6 py-4">
                    {{ $socialMedia->links() }}
                </div>
            </div>
        @endif
    </section>
@endsection
