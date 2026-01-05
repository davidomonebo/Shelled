@extends('layouts.main.index')

@section('title', 'About Us')

@section('content')
    <section class="py-16 bg-linear-to-br from-blue-100 via-white to-amber-100">
        <div class="max-w-5xl mx-auto px-6 text-center flex flex-col gap-6">
            <span class="text-sm font-semibold tracking-widest uppercase text-blue-600">About MegCart</span>
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900">Built for modern commerce</h1>
            <p class="text-lg md:text-xl text-gray-600">
                At MegCart, we bring together curated products, transparent pricing, and delightful service so that every
                purchase feels effortless from discovery to delivery.
            </p>
            <div class="grid gap-4 sm:grid-cols-3">
                <div class="bg-white/80 backdrop-blur rounded-xl p-6 shadow-sm border border-white/60">
                    <p class="text-3xl font-bold text-blue-700">10k+</p>
                    <p class="mt-1 text-sm uppercase tracking-wide text-gray-500">Products curated</p>
                </div>
                <div class="bg-white/80 backdrop-blur rounded-xl p-6 shadow-sm border border-white/60">
                    <p class="text-3xl font-bold text-blue-700">500+</p>
                    <p class="mt-1 text-sm uppercase tracking-wide text-gray-500">Trusted brands</p>
                </div>
                <div class="bg-white/80 backdrop-blur rounded-xl p-6 shadow-sm border border-white/60">
                    <p class="text-3xl font-bold text-blue-700">98%</p>
                    <p class="mt-1 text-sm uppercase tracking-wide text-gray-500">Customer satisfaction</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20">
        <div class="max-w-6xl mx-auto px-6 grid gap-12 md:grid-cols-2">
            <div class="flex flex-col gap-6">
                <h2 class="text-3xl font-bold text-gray-900">Our story</h2>
                <p class="text-gray-600 leading-relaxed">
                    MegCart was created to remove the friction from online shopping. We partner with reliable brands,
                    negotiate fair prices, and orchestrate logistics so that you can focus on enjoying the products you love.
                </p>
                <div class="flex flex-col gap-4">
                    <div class="flex gap-4 items-start">
                        <span class="flex h-12 w-12 items-center justify-center rounded-full bg-blue-100 text-blue-600 font-semibold">1</span>
                        <div class="flex flex-col gap-1">
                            <h3 class="text-lg font-semibold text-gray-900">Personalized discovery</h3>
                            <p class="text-gray-600">Smart recommendations tailor every browsing session to your taste and lifestyle.</p>
                        </div>
                    </div>
                    <div class="flex gap-4 items-start">
                        <span class="flex h-12 w-12 items-center justify-center rounded-full bg-blue-100 text-blue-600 font-semibold">2</span>
                        <div class="flex flex-col gap-1">
                            <h3 class="text-lg font-semibold text-gray-900">Verified quality</h3>
                            <p class="text-gray-600">Every supplier is vetted for sustainability, craftsmanship, and long-term reliability.</p>
                        </div>
                    </div>
                    <div class="flex gap-4 items-start">
                        <span class="flex h-12 w-12 items-center justify-center rounded-full bg-blue-100 text-blue-600 font-semibold">3</span>
                        <div class="flex flex-col gap-1">
                            <h3 class="text-lg font-semibold text-gray-900">Support without friction</h3>
                            <p class="text-gray-600">Our specialists track each order end-to-end and keep you updated at every milestone.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="relative">
                <div class="bg-white rounded-3xl shadow-xl border border-gray-100 p-10 flex flex-col gap-6">
                    <div class="flex flex-col gap-2">
                        <span class="text-sm font-semibold uppercase tracking-widest text-amber-500">What sets us apart</span>
                        <h3 class="text-2xl font-bold text-gray-900">Experience engineered for trust</h3>
                    </div>
                    <p class="text-gray-600 leading-relaxed">
                        From real-time inventory insights to predictive shipping windows, every capability inside MegCart
                        is designed to help you buy with confidence.
                    </p>
                    <div class="grid gap-4">
                        <div class="flex gap-4">
                            <div class="h-12 w-12 rounded-xl bg-amber-100 text-amber-600 font-semibold flex items-center justify-center">24/7</div>
                            <div class="flex flex-col gap-1">
                                <h4 class="text-lg font-semibold text-gray-900">Concierge service</h4>
                                <p class="text-gray-600">Chat, email, and phone teams ready to solve issues the moment they arise.</p>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <div class="h-12 w-12 rounded-xl bg-blue-100 text-blue-600 font-semibold flex items-center justify-center">99%</div>
                            <div class="flex flex-col gap-1">
                                <h4 class="text-lg font-semibold text-gray-900">On-time delivery</h4>
                                <p class="text-gray-600">A logistics network that keeps orders moving with proactive notifications.</p>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <div class="h-12 w-12 rounded-xl bg-teal-100 text-teal-600 font-semibold flex items-center justify-center">4.9</div>
                            <div class="flex flex-col gap-1">
                                <h4 class="text-lg font-semibold text-gray-900">Community reviews</h4>
                                <p class="text-gray-600">Verified buyers share honest feedback so you can purchase with clarity.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="absolute -bottom-10 -right-6 hidden md:block h-28 w-28 rounded-full bg-blue-200/70 blur-2xl"></div>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="max-w-6xl mx-auto px-6 flex flex-col gap-12">
            <div class="text-center flex flex-col gap-3">
                <span class="text-sm font-semibold tracking-widest uppercase text-blue-600">Values we live by</span>
                <h2 class="text-3xl font-bold text-gray-900">The principles behind every MegCart order</h2>
                <p class="text-gray-600">Our team is guided by a shared commitment to transparency, responsibility, and innovation.</p>
            </div>
            <div class="grid gap-6 md:grid-cols-2">
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8 flex flex-col gap-3">
                    <h3 class="text-xl font-semibold text-gray-900">Customer obsession</h3>
                    <p class="text-gray-600">We map the entire customer journey and iterate constantly to elevate every interaction.</p>
                </div>
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8 flex flex-col gap-3">
                    <h3 class="text-xl font-semibold text-gray-900">Sustainable growth</h3>
                    <p class="text-gray-600">Packaging, deliveries, and partners are chosen with environmental and community impact in mind.</p>
                </div>
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8 flex flex-col gap-3">
                    <h3 class="text-xl font-semibold text-gray-900">Data with integrity</h3>
                    <p class="text-gray-600">We harness insights responsibly to protect privacy while improving the shopping experience.</p>
                </div>
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8 flex flex-col gap-3">
                    <h3 class="text-xl font-semibold text-gray-900">Inclusive partnerships</h3>
                    <p class="text-gray-600">Our marketplace showcases emerging creators alongside global leaders to celebrate diverse voices.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20">
        <div class="max-w-5xl mx-auto px-6 flex flex-col gap-10">
            <div class="flex flex-col gap-3 text-center">
                <span class="text-sm font-semibold tracking-widest uppercase text-amber-500">Looking ahead</span>
                <h2 class="text-3xl font-bold text-gray-900">We design tomorrow&rsquo;s retail, today</h2>
                <p class="text-gray-600">MegCart is constantly experimenting with immersive product discovery, faster fulfillment, and localized services to help every shopper feel seen.</p>
            </div>
            <div class="grid gap-6 md:grid-cols-3">
                <div class="rounded-2xl border border-gray-100 p-6 shadow-sm bg-white">
                    <h3 class="text-lg font-semibold text-gray-900">Immersive storefronts</h3>
                    <p class="mt-2 text-gray-600">Rich media, virtual try-ons, and community playlists connect you with products that inspire.</p>
                </div>
                <div class="rounded-2xl border border-gray-100 p-6 shadow-sm bg-white">
                    <h3 class="text-lg font-semibold text-gray-900">Predictive logistics</h3>
                    <p class="mt-2 text-gray-600">AI-powered inventory planning keeps the items you love available exactly when you need them.</p>
                </div>
                <div class="rounded-2xl border border-gray-100 p-6 shadow-sm bg-white">
                    <h3 class="text-lg font-semibold text-gray-900">Community marketplace</h3>
                    <p class="mt-2 text-gray-600">Curated drops give independent makers a global stage alongside established brands.</p>
                </div>
            </div>
            <div class="rounded-3xl bg-linear-to-r from-blue-600 to-blue-800 text-white p-10 flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                <div class="flex flex-col gap-2">
                    <h3 class="text-2xl font-bold">Join the MegCart movement</h3>
                    <p class="text-white/80">Subscribe to product previews, innovation updates, and behind-the-scenes stories from our team.</p>
                </div>
                <a href="{{ route('main.product.index') }}" class="inline-flex items-center justify-center rounded-full bg-white text-blue-700 font-semibold px-8 py-3 transition-colors hover:bg-blue-50">Explore the marketplace</a>
            </div>
        </div>
    </section>
@endsection
