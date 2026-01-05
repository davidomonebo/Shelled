<footer class="flex gap-2 flex-col text-center text-sm text-gray-800">
    <nav class="flex gap-6 justify-center">
        <a href="{{ route('legal.privacy.index') }}" class="hover:text-blue-800 transition-colors">
            Privacy Policy
        </a>
        <a href="{{ route('legal.terms.index') }}" class="hover:text-blue-800 transition-colors">
            Terms of Service
        </a>
    </nav>

    <p>&copy; {{ date('Y') }} Megcart. All rights reserved.</p>
</footer>
