<footer class="py-5% flex flex-col gap-10 default-spacing bg-neutral-900 text-white">
    <div class="flex flex-wrap gap-10 md:gap-40">
        <div class="flex gap-6 flex-1 flex-col basis-80">
            {{-- logo --}}
            <a href="{{ route('main.home.index') }}" class="mr-auto flex items-center">
                <img src="{{ asset('icons/logo.jpg') }}" alt="Megcart Logo" class="h-10">
            </a>

            <p class="text-gray-400 max-w-md">
                Your ultimate shopping destination. Discover amazing products, unbeatable prices, and exceptional
                service all in one place.
            </p>

            <nav class="flex gap-4">
                <a href="#" class="text-gray-400 hover:text-primary-400 transition-colors">
                    <i class="fab fa-facebook-f"></i>
                </a>
                <a href="#" class="text-gray-400 hover:text-primary-400 transition-colors">
                    <i class="fab fa-twitter"></i>
                </a>
                <a href="#" class="text-gray-400 hover:text-primary-400 transition-colors">
                    <i class="fab fa-instagram"></i>
                </a>
                <a href="#" class="text-gray-400 hover:text-primary-400 transition-colors">
                    <i class="fab fa-linkedin-in"></i>
                </a>
            </nav>
        </div>

        <div class="flex gap-8 flex-1 flex-col basis-40">
            <b class="text-lg">Quick Links</b>

            <nav class="flex flex-col gap-3">
                <a href="{{ route('main.about.index') }}" class="text-gray-400 hover:text-white transition-all">
                    About Us
                </a>

                <a href="{{ route('main.contact.index') }}" class="text-gray-400 hover:text-white transition-all">
                    Contact Us
                </a>

                <a href="{{ route('main.product.index') }}" class="text-gray-400 hover:text-white transition-all">
                    Products
                </a>

                <a href="{{ route('main.category.index') }}" class="text-gray-400 hover:text-white transition-all">
                    Categories
                </a>
            </nav>
        </div>

        <div class="flex gap-8 flex-1 flex-col basis-40">
            <b class="text-lg">Support</b>

            <nav class="flex flex-col gap-3">
                <a href="#" class="text-gray-400 hover:text-white transition-all">
                    Help Center
                </a>

                <a href="#" class="text-gray-400 hover:text-white transition-all">
                    Shipping Info
                </a>

                <a href="#" class="text-gray-400 hover:text-white transition-all">
                    Track Order
                </a>

                <a href="#" class="text-gray-400 hover:text-white transition-all">
                    Return Policy
                </a>
            </nav>
        </div>
    </div>

    <div class="flex pt-6 gap-10 flex-wrap items-center justify-between border-t border-gray-800">
        <div class="flex flex-col">
            <h3 class="text-lg font-semibold">Stay Updated</h3>
            <p class="text-gray-400">Subscribe to get special offers and updates.</p>
        </div>

        <form action="{{ route('subscribe') }}" method="POST" class="flex gap-2 flex-1 flex-wrap md:flex-none">
            @csrf
            <input required type="email" name="email" placeholder="Email address..."
                class="flex-1 h-10 md:w-96 bg-gray-800 border border-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 text-white placeholder-gray-400 p-2" />
            <button type="submit"
                class="px-6 h-10 flex-1 md:flex-none rounded-md cursor-pointer bg-indigo-950 whitespace-nowrap">Subscribe</button>
        </form>
    </div>

    <div class="flex pt-6 gap-10 flex-wrap items-center justify-between border-t border-gray-800">
        <p>&copy; {{ date('Y') }} Megcart. All rights reserved.</p>

        <nav class="flex gap-4 text-sm items-center">
            <a href="{{ route('legal.faq.index') }}" class="hover:text-current transition-all">
                FAQ
            </a>
            <a href="{{ route('legal.privacy.index') }}" class="hover:text-current transition-all">
                Privacy Policy
            </a>
            <a href="{{ route('legal.terms.index') }}" class="hover:text-current transition-all">
                Terms of Service
            </a>
        </nav>
    </div>
</footer>
