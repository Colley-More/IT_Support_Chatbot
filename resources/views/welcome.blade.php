<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>AIMSOFT IT Support Chatbot</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>

        body{

            font-family:'Plus Jakarta Sans',sans-serif;

        }

    </style>

</head>

<body class="min-h-screen bg-slate-50 flex items-center justify-center relative overflow-x-hidden">

    <!-- Watermark -->

    <div class="absolute inset-0 flex items-center justify-center pointer-events-none">

        <img src="{{ asset('images/Chatbot_logo.png') }}"
             alt="Chatbot Watermark"
             class="w-[900px] opacity-10">

    </div>

    <!-- Main Container -->

    <div class="relative z-10 w-full max-w-7xl px-6 py-12">

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

            <!-- ========================================= -->
            <!-- LEFT SIDE -->
            <!-- ========================================= -->

            <div>

                <h1 class="text-5xl lg:text-6xl font-extrabold text-blue-900 leading-tight">

                    Smart IT Support

                    <br>

                    Made Easy

                </h1>

                <p class="mt-6 text-lg text-gray-600">

                    Welcome to the AIMSOFT IT Support Portal.

                    Get instant answers from our AI Chatbot,

                    browse the Knowledge Base,

                    or submit and track support tickets seamlessly.

                </p>

            </div>

            <!-- ========================================= -->
            <!-- RIGHT SIDE -->
            <!-- ========================================= -->

            <div class="bg-white rounded-2xl shadow-xl border border-gray-200 p-8">

                <div class="mb-6">

                    <h2 class="text-2xl font-bold text-gray-800">

                        Account Login

                    </h2>

                    <p class="text-gray-500">

                        Enter your credentials to continue.

                    </p>

                </div>

                <!-- Success -->

                @if(session('status'))

                    <div class="mb-4 bg-green-100 border border-green-300 text-green-700 rounded-lg p-3">

                        {{ session('status') }}

                    </div>

                @endif

                <form method="POST"
                      action="{{ route('login') }}"
                      class="space-y-5">

                    @csrf

                    <!-- Email -->

                    <div>

                        <label class="block font-semibold mb-2">

                            Email Address

                        </label>

                        <div class="relative">

                            <i class="fas fa-envelope absolute left-4 top-4 text-gray-400"></i>

                            <input

                                type="email"

                                name="email"

                                value="{{ old('email') }}"

                                class="w-full pl-11 pr-4 py-3 rounded-xl border-gray-300 focus:border-blue-900 focus:ring-blue-900"

                                placeholder="you@example.com"

                                required>

                        </div>

                        @error('email')

                            <p class="text-red-600 text-sm mt-2">

                                {{ $message }}

                            </p>

                        @enderror

                    </div>

                    <!-- Password -->

                    <div>

                        <div class="flex justify-between mb-2">

                            <label class="font-semibold">

                                Password

                            </label>

                            @if(Route::has('password.request'))

                                <a href="{{ route('password.request') }}"

                                   class="text-sm text-blue-900 hover:text-red-600">

                                    Forgot Password?

                                </a>

                            @endif

                        </div>

                        <div class="relative">

                            <i class="fas fa-lock absolute left-4 top-4 text-gray-400"></i>

                            <input

                                type="password"

                                name="password"

                                class="w-full pl-11 pr-4 py-3 rounded-xl border-gray-300 focus:border-blue-900 focus:ring-blue-900"

                                placeholder="••••••••"

                                required>

                        </div>

                        @error('password')

                            <p class="text-red-600 text-sm mt-2">

                                {{ $message }}

                            </p>

                        @enderror

                    </div>

                    <!-- Remember -->

                    <div class="flex justify-between items-center">

                        <label class="flex items-center">

                            <input

                                type="checkbox"

                                name="remember"

                                class="rounded border-gray-300">

                            <span class="ml-2 text-sm text-gray-600">

                                Remember Me

                            </span>

                        </label>

                    </div>

                    <!-- Login Button -->

                    <button

                        type="submit"

                        class="w-full bg-blue-900 hover:bg-blue-800 text-white font-bold py-3 rounded-xl">

                        Login

                    </button>

                </form>

                <!-- Register -->

                @if(Route::has('register'))

                    <div class="mt-6 text-center">

                        <p class="text-gray-500">

                            Don't have an account?

                            <a href="{{ route('register') }}"

                               class="text-red-600 font-semibold hover:underline">

                                Register Here

                            </a>

                        </p>

                    </div>

                @endif

            </div>

        </div>

    </div>

</body>

</html>
