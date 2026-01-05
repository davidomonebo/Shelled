<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Auth')</title>
    {{-- Assuming you have a way to include your CSS, e.g., Vite --}}
    @vite('resources/styles/global.css')
</head>

<body class="flex flex-row w-screen h-screen overflow-hidden">
    {{-- Auth Sidebar --}}
    @include('layouts.auth.sections.sidebar')

    <main class="p-5% lg:py-2% flex gap-4 lg:gap-10 basis-80 flex-1 flex-col">
        {{-- Auth Header --}}
        @include('layouts.auth.sections.header')

        @yield('content')

        {{-- Auth Footer --}}
        @include('layouts.auth.sections.footer')
    </main>
</body>
@yield('script')

</html>
