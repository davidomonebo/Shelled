@extends('layouts.main.index')

@section('title', 'Privacy')

@section('content')
    {{-- Banner re-usable header --}}
    @include('partials.secondary.banner', [
        'class' => 'p-0',
        'title' => 'Privacy Policy',
    ])

    {{-- main content --}}
    <section class="flex flex-col gap-6">
        <section>
            <h2 class="text-2xl font-bold text-gray-700 mb-2">1. Information We Collect</h2>
            <p class="text-gray-600 leading-relaxed">We may collect personal information from you such as your name, email
                address, and shipping address when you place an order or create an account on our website.</p>
        </section>

        <section>
            <h2 class="text-2xl font-bold text-gray-700 mb-2">2. How We Use Your Information</h2>
            <p class="text-gray-600 leading-relaxed">We use the information we collect to process your orders, communicate
                with you about your orders, and to provide you with a personalized shopping experience.</p>
        </section>

        <section>
            <h2 class="text-2xl font-bold text-gray-700 mb-2">3. Information Sharing</h2>
            <p class="text-gray-600 leading-relaxed">We do not sell, trade, or otherwise transfer your personal information
                to outside parties. This does not include trusted third parties who assist us in operating our website,
                conducting our business, or servicing you, so long as those parties agree to keep this information
                confidential.</p>
        </section>

        <section>
            <h2 class="text-2xl font-bold text-gray-700 mb-2">4. Data Security</h2>
            <p class="text-gray-600 leading-relaxed">We implement a variety of security measures to maintain the safety of
                your personal information when you place an order or enter, submit, or access your personal information.</p>
        </section>

        <section>
            <h2 class="text-2xl font-bold text-gray-700 mb-2">5. Cookies</h2>
            <p class="text-gray-600 leading-relaxed">We use cookies to help us remember and process the items in your
                shopping cart and understand and save your preferences for future visits.</p>
        </section>

        <section>
            <h2 class="text-2xl font-bold text-gray-700 mb-2">6. Your Consent</h2>
            <p class="text-gray-600 leading-relaxed">By using our site, you consent to our privacy policy.</p>
        </section>

        <section>
            <h2 class="text-2xl font-bold text-gray-700 mb-2">7. Changes to our Privacy Policy</h2>
            <p class="text-gray-600 leading-relaxed">If we decide to change our privacy policy, we will post those changes
                on this page.</p>
        </section>
    </section>
@endsection
