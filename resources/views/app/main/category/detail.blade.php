@extends('layouts.main.index')

@section('title', $category->name . ' Products')

@section('content')
    @include('partials.secondary.banner', [
        'class' => 'p-0',
        'title' => $category->name,
        'action_label' => 'Back to Categories',
        'action_href' => route('main.category.index'),
    ])

    <section class="container mx-auto px-4 py-8">
        @if ($products->isEmpty())
            <div class="text-center py-10">
                <p class="text-gray-600 text-lg">No products found in this category.</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach ($products as $product)
                    @include('partials.cards.product', ['class' => 'basis-68', 'product' => $product])
                @endforeach
            </div>

            <div class="mt-8">
                {{ $products->links() }}
            </div>
        @endif
    </section>
@endsection
