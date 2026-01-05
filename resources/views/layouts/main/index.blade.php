<!DOCTYPE html>
<html lang="en">

<head>
    <title>@yield('title', 'Main')</title>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="//unpkg.com/alpinejs" defer></script>

    {{-- Font Awesome CDN --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    {{-- Tailwind CSS stylesheet --}}
    @vite('resources/styles/global.css')
</head>

<body class="flex flex-col min-h-screen">
    {{-- Main Header --}}
    @include('layouts.main.sections.header')

    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Main Footer --}}
    @include('layouts.main.sections.footer')

    {{-- Toast Notification --}}
    <div id="toast" class="fixed top-4 right-4 border px-4 py-3 rounded shadow-lg z-50 transition-all duration-300"
        x-data="{ show: false, message: '', type: 'success' }" x-show="show" x-transition x-cloak
        :class="{ 'bg-green-100 border-green-400 text-green-700': type === 'success', 'bg-red-100 border-red-400 text-red-700': type === 'error' }">
        <p x-text="message"></p>
        <button @click="show = false" class="ml-4 text-gray-500 hover:text-gray-700">&times;</button>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize Alpine.js toast data
            const toast = document.getElementById('toast');

            // Function to show toast notification
            window.showToast = function(message, type = 'success') {
                if (!toast || !toast.__x) return;

                toast.__x.$data.message = message;
                toast.__x.$data.type = type;
                toast.__x.$data.show = true;

                // Auto-hide after 3 seconds
                setTimeout(() => {
                    if (toast.__x) {
                        toast.__x.$data.show = false;
                    }
                }, 3000);
            };

            // Helper for AJAX responses
            window.handleAjaxResponse = function(response) {
                if (response.success) {
                    showToast(response.message, 'success');

                    // Update cart count if provided
                    if (response.cart_count !== undefined) {
                        updateCartCount(response.cart_count);
                    }

                    // Update favorites count if provided
                    if (response.favorites_count !== undefined) {
                        updateFavoritesCount(response.favorites_count);
                    }
                } else {
                    showToast(response.message, 'error');
                }

                return response;
            };

            // Function to update cart count (for header/navbar)
            window.updateCartCount = function(count) {
                const cartElement = document.querySelector('[data-cart-count]');
                if (cartElement) {
                    cartElement.textContent = count > 0 ? `(${count})` : '';
                    cartElement.style.display = count > 0 ? 'inline' : 'none';
                }
            };

            // Function to update favorites count
            window.updateFavoritesCount = function(count) {
                const favoriteElement = document.querySelector('[data-favorites-count]');
                if (favoriteElement) {
                    favoriteElement.textContent = count > 0 ? `(${count})` : '';
                    favoriteElement.style.display = count > 0 ? 'inline' : 'none';
                }
            };

            // Show server-side flash message if present
            const serverMessage = '{{ session('success') ?: session('error') }}';
            if (serverMessage.trim() !== '') {
                const messageType = '{{ session('success') ? 'success' : 'error' }}';
                showToast(serverMessage, messageType);
            }
        });
    </script>
</body>
@yield('script')

</html>
