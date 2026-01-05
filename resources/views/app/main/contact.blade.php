@extends('layouts.main.index')

@section('title', 'Contact Us')

@section('content')
    <section class="py-16 bg-linear-to-br from-blue-100 via-white to-amber-100">
        <div class="max-w-4xl mx-auto px-6 text-center flex flex-col gap-6">
            <span class="text-sm font-semibold tracking-widest uppercase text-blue-600">Support Center</span>
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900">Let&rsquo;s build your next order together</h1>
            <p class="text-lg md:text-xl text-gray-600">
                Our Customer Success team is available around the clock to answer questions, tailor recommendations, and
                keep every MegCart delivery on track.
            </p>
            <div class="grid gap-4 sm:grid-cols-3">
                <div class="bg-white/80 backdrop-blur rounded-xl p-6 shadow-sm border border-white/60">
                    <p class="text-3xl font-bold text-blue-700">15 min</p>
                    <p class="mt-1 text-sm uppercase tracking-wide text-gray-500">Avg response time</p>
                </div>
                <div class="bg-white/80 backdrop-blur rounded-xl p-6 shadow-sm border border-white/60">
                    <p class="text-3xl font-bold text-blue-700">24/7</p>
                    <p class="mt-1 text-sm uppercase tracking-wide text-gray-500">Global coverage</p>
                </div>
                <div class="bg-white/80 backdrop-blur rounded-xl p-6 shadow-sm border border-white/60">
                    <p class="text-3xl font-bold text-blue-700">4.9/5</p>
                    <p class="mt-1 text-sm uppercase tracking-wide text-gray-500">Client satisfaction</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20">
        <div class="max-w-6xl mx-auto px-6 flex flex-col gap-12">
            <div class="text-center flex flex-col gap-3">
                <span class="text-sm font-semibold tracking-widest uppercase text-amber-500">Direct lines</span>
                <h2 class="text-3xl font-bold text-gray-900">Talk to the right expert in minutes</h2>
                <p class="text-gray-600">Choose the channel that fits best and we&rsquo;ll match you with a specialist who understands your needs.</p>
            </div>
            <div class="grid gap-6 md:grid-cols-3">
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8 flex flex-col gap-3">
                    <h3 class="text-xl font-semibold text-gray-900">Customer success</h3>
                    <p class="text-gray-600">Track orders, request returns, or resolve delivery questions instantly.</p>
                    <a href="mailto:support@megcart.com" class="inline-flex items-center gap-2 text-blue-600 font-semibold hover:underline">support@megcart.com</a>
                </div>
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8 flex flex-col gap-3">
                    <h3 class="text-xl font-semibold text-gray-900">Sales advisory</h3>
                    <p class="text-gray-600">Get curated product bundles and enterprise pricing for your organization.</p>
                    <a href="mailto:partners@megcart.com" class="inline-flex items-center gap-2 text-blue-600 font-semibold hover:underline">partners@megcart.com</a>
                </div>
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8 flex flex-col gap-3">
                    <h3 class="text-xl font-semibold text-gray-900">Press &amp; media</h3>
                    <p class="text-gray-600">Connect with our communications team for interviews, assets, and insights.</p>
                    <a href="mailto:press@megcart.com" class="inline-flex items-center gap-2 text-blue-600 font-semibold hover:underline">press@megcart.com</a>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="max-w-6xl mx-auto px-6 grid gap-12 lg:grid-cols-[2fr_1fr]">
            <div class="flex flex-col gap-8">
                <h2 class="text-3xl font-bold text-gray-900">How we support you</h2>
                <div class="grid gap-6 md:grid-cols-2">
                    <div class="rounded-2xl bg-white border border-gray-100 p-6 shadow-sm flex flex-col gap-2">
                        <h3 class="text-lg font-semibold text-gray-900">Conversational assistance</h3>
                        <p class="text-gray-600">Start a live chat from your order dashboard for instant help with personalized recommendations.</p>
                    </div>
                    <div class="rounded-2xl bg-white border border-gray-100 p-6 shadow-sm flex flex-col gap-2">
                        <h3 class="text-lg font-semibold text-gray-900">Dedicated follow-up</h3>
                        <p class="text-gray-600">High-priority cases receive proactive updates until every question is resolved.</p>
                    </div>
                    <div class="rounded-2xl bg-white border border-gray-100 p-6 shadow-sm flex flex-col gap-2">
                        <h3 class="text-lg font-semibold text-gray-900">Knowledge center</h3>
                        <p class="text-gray-600">Step-by-step guides and policy details cover shipping, returns, payments, and more.</p>
                    </div>
                    <div class="rounded-2xl bg-white border border-gray-100 p-6 shadow-sm flex flex-col gap-2">
                        <h3 class="text-lg font-semibold text-gray-900">Community insights</h3>
                        <p class="text-gray-600">Join product drop discussions and learn from fellow shoppers in our private forums.</p>
                    </div>
                </div>
                <a href="{{ route('legal.faq.index') }}" class="inline-flex items-center justify-center rounded-full bg-blue-600 text-white font-semibold px-8 py-3 self-start transition-colors hover:bg-blue-700">Browse the help center</a>
            </div>
            <div class="flex flex-col gap-6 rounded-3xl bg-white p-8 shadow-xl border border-gray-100">
                <div class="flex flex-col gap-2">
                    <span class="text-sm font-semibold tracking-widest uppercase text-amber-500">Availability</span>
                    <h3 class="text-2xl font-bold text-gray-900">Always-on partnership</h3>
                </div>
                <div class="flex flex-col gap-3 text-gray-600">
                    <div class="flex items-center justify-between">
                        <span class="font-semibold text-gray-900">Live chat</span>
                        <span>24/7</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="font-semibold text-gray-900">Phone support</span>
                        <a href="tel:+18001234567" class="text-blue-600 font-semibold hover:underline">+1 (800) 123-4567</a>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="font-semibold text-gray-900">Email</span>
                        <span>Replies within 12 hours</span>
                    </div>
                </div>
                <div class="flex flex-col gap-2 text-gray-600">
                    <span class="font-semibold text-gray-900">Headquarters</span>
                    <p>240 Market Street, Suite 500<br>San Francisco, CA 94105</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20">
        <div class="max-w-5xl mx-auto px-6 flex flex-col gap-8">
            <div class="text-center flex flex-col gap-3">
                <span class="text-sm font-semibold tracking-widest uppercase text-blue-600">Next steps</span>
                <h2 class="text-3xl font-bold text-gray-900">We&rsquo;re ready whenever you are</h2>
                <p class="text-gray-600">Share what you&rsquo;re working on and we&rsquo;ll tailor a plan that accelerates your growth with MegCart.</p>
            </div>
            <div class="rounded-3xl bg-linear-to-r from-blue-600 to-blue-800 text-white p-10 flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                <div class="flex flex-col gap-2">
                    <h3 class="text-2xl font-bold">Schedule a strategy session</h3>
                    <p class="text-white/80">Pick a time with our specialists to explore custom catalogs, fulfillment options, and analytics.</p>
                </div>
                <a href="mailto:strategy@megcart.com" class="inline-flex items-center justify-center rounded-full bg-white text-blue-700 font-semibold px-8 py-3 transition-colors hover:bg-blue-50">Book via email</a>
            </div>
        </div>
    </section>
@endsection
