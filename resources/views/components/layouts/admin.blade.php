<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>AIMSOFT IT SUPPORT CHATBOT</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body class="bg-gray-100">

<div class="flex h-screen overflow-hidden">

    <!-- Sidebar -->

    @include('admin.sidebar')

    <!-- Main Content -->

    <div class="flex-1 flex flex-col overflow-hidden relative">

        <!-- Chatbot Watermark -->

        <div class="absolute inset-0 flex items-center justify-center pointer-events-none">

            <img src="{{ asset('images/chatbot_logo.png') }}"
                 alt="Chatbot Watermark"
                 class="w-[1500px] opacity-500">

        </div>

        <!-- Top Navigation -->

        @include('admin.navbar')

        <!-- Main Page Content -->

        <main class="flex-1 overflow-y-auto relative z-10 p-8">

            {{ $slot }}

        </main>

    </div>

</div>

</body>

</html>
