@extends('layouts.dash.index')

@section('title', 'View Setting')

@section('content')
    @include('partials.secondary.banner', [
        'class' => 'p-0',
        'title' => 'View Setting: ' . $setting->name,
        'action_label' => 'Back to Settings',
        'action_href' => route('admin.settings.index'),
        'icon' => 'fa-list',
    ])

    <section class="container mx-auto flex flex-col gap-6 rounded-xl border border-slate-200 bg-white p-6 px-4 py-8 shadow-sm">
        <h2 class="text-2xl font-bold text-slate-800">Setting Details</h2>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <div>
                <label class="block text-sm font-medium text-slate-700">Type</label>
                <p class="mt-1 text-sm capitalize text-slate-800">{{ $setting->type }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700">Name</label>
                <p class="mt-1 text-sm text-slate-800">{{ $setting->name }}</p>
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700">URL or Contact</label>
                <p class="mt-1 text-sm text-slate-800">
                    @if ($setting->url)
                        <a href="{{ $setting->url }}" target="_blank"
                            class="text-indigo-600 hover:underline">{{ $setting->url }}</a>
                    @else
                        N/A
                    @endif
                </p>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700">Icon</label>
                <p class="mt-1 flex items-center text-sm text-slate-800">
                    @if ($setting->icon)
                        <i class="{{ $setting->icon }} mr-2"></i> {{ $setting->icon }}
                    @else
                        N/A
                    @endif
                </p>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700">Color</label>
                <p class="mt-1 flex items-center text-sm text-slate-800">
                    @if ($setting->color)
                        <div class="mr-2 h-6 w-6 rounded border" style="background-color: {{ $setting->color }}"></div>
                        {{ $setting->color }}
                    @else
                        N/A
                    @endif
                </p>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700">Active</label>
                <span
                    class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $setting->active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                    {{ $setting->active ? 'Yes' : 'No' }}
                </span>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700">Created At</label>
                <p class="mt-1 text-sm text-slate-800">{{ $setting->created_at->format('M d, Y H:i') }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700">Updated At</label>
                <p class="mt-1 text-sm text-slate-800">{{ $setting->updated_at->format('M d, Y H:i') }}</p>
            </div>
        </div>

        <div class="flex justify-end gap-4 border-t border-slate-200 pt-4">
            <a href="{{ route('admin.settings.edit', $setting) }}"
                class="rounded-lg bg-indigo-600 px-4 py-2 text-white transition-colors hover:bg-indigo-700">
                Edit
            </a>
        </div>
    </section>
@endsection
