<nav class="bg-white shadow-md border-b border-gray-200 relative z-20">

    <div class="flex items-center justify-between px-8 h-20">

        <!-- Left Side -->

        <div class="flex items-center space-x-5">

         <div>

                <h1 class="text-2xl font-bold text-blue-900">

                    AIMSOFT

                </h1>

                <p class="text-sm text-black-500">

                    IT Support Chatbot

                </p>

            </div>

        </div>

        <!-- Search -->

        <div class="hidden lg:flex flex-1 justify-center px-12">

            <div class="relative w-full max-w-xl">

                <input
                    type="text"
                    placeholder="Search..."
                    class="w-full border rounded-lg pl-11 pr-4 py-2 focus:ring-2 focus:ring-blue-800">

                <i class="fas fa-search absolute left-4 top-3 text-gray-400"></i>

            </div>

        </div>

        <!-- Right Side -->

        <div class="flex items-center space-x-6">

    

            <!-- Notifications -->

            <button class="relative">

                <i class="fas fa-bell text-xl text-blue-900"></i>

                <span class="absolute -top-2 -right-2 bg-red-600 text-white rounded-full text-xs px-1">

                    0

                </span>

            </button>

            <!-- User Dropdown -->

            <details class="relative">

                <summary class="list-none cursor-pointer flex items-center space-x-3">

                    

                    <!-- Name & Role -->
                    <div class="hidden lg:block text-left">
                        <p class="font-semibold text-gray-800 leading-tight">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-red-600 font-medium">Administrator</p>
                    </div>

                    <i class="fas fa-chevron-down text-gray-400 text-xs"></i>

                </summary>

                <!-- Dropdown Menu -->
                <div class="absolute right-0 mt-3 w-56 bg-white rounded-xl shadow-xl border border-gray-100 z-50 py-2">

                    <!-- User Info Header -->
                    <div class="px-5 py-3 border-b border-gray-100">
                        <p class="font-bold text-gray-800">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-gray-500">{{ Auth::user()->email }}</p>
                    </div>

                    <!-- Profile -->
                    <a href="{{ route('profile.edit') }}"
                       class="flex items-center px-5 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-900 transition">
                        <i class="fas fa-user-cog w-5 mr-3 text-blue-900"></i>
                        My Profile
                    </a>

                    <hr class="border-gray-100">

                    <!-- Logout -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="w-full flex items-center px-5 py-3 text-red-600 hover:bg-red-50 transition">
                            <i class="fas fa-sign-out-alt w-5 mr-3"></i>
                            Logout
                        </button>
                    </form>

                </div>

            </details>

        </div>

    </div>

</nav>
