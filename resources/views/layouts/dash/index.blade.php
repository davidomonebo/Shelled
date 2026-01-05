<!DOCTYPE html>
<html lang="en">

<head>
    <title>@yield('title', 'Dashboard')| Admin</title>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="//unpkg.com/alpinejs" defer></script>

    {{-- Font Awesome CDN --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    {{-- EasyMDE CSS --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/easymde/dist/easymde.min.css">

    {{-- Tailwind CSS stylesheet --}}
    @vite('resources/styles/global.css')
</head>

<body class="flex h-screen w-screen flex-row bg-slate-50 text-slate-800">
    {{-- Sidebar --}}
    @include('layouts.dash.sections.sidebar')

    <main class="flex flex-1 flex-col">
        {{-- Navebar --}}
        @include('layouts.dash.sections.navbar')

        <section class="flex flex-1 flex-col overflow-auto p-6 md:p-8">
            <div class="flex-1">
                @yield('content')
            </div>
        </section>

    </main>
</body>

{{-- EasyMDE JS --}}
<script src="https://cdn.jsdelivr.net/npm/easymde/dist/easymde.min.js"></script>

@yield('script')

</html>
