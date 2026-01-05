@props(['class', 'title', 'action_href', 'action_label', 'icon'])

<section class="w-full {{ $class ?? '' }}">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <header class="flex flex-wrap items-center justify-between gap-3 py-6 border-b border-gray-100">
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-gray-900">{{ $title ?? 'Page' }}</h1>
            @if (!empty($action_href))
                <a href="{{ $action_href }}"
                    class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-semibold text-gray-700 shadow-sm hover:text-blue-700 hover:border-blue-300">
                    @if (!empty($icon))
                        <span class="{{ $icon }}"></span>
                    @else
                        <span class="fa-solid fa-arrow-left"></span>
                    @endif
                    <span>{{ $action_label ?? 'Continue shopping' }}</span>
                </a>
            @endif
        </header>
    </div>
</section>
