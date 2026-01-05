@extends('layouts.main.index')

@section('title', 'FAQ')

@section('content')
    {{-- Banner re-usable header --}}
    @include('partials.secondary.banner', [
        'class' => 'p-0',
        'title' => 'Frequently Asked Questions',
    ])

    {{-- main content --}}
    <section class="flex flex-col gap-6">
        @forelse($faqs as $index => $faq)
            <section>
                <h2 class="text-2xl font-bold text-gray-700 mb-2">{{ $index + 1 }}. {{ $faq['question'] }}</h2>
                <p class="text-gray-600 leading-relaxed">{{ $faq['answer'] }}</p>
            </section>
        @empty
            <div class="text-center py-10 bg-gray-50 rounded-lg">
                <p class="text-gray-600 text-lg">No FAQ content available.</p>
            </div>
        @endforelse
    </section>
@endsection
