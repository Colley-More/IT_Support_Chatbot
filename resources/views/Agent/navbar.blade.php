<header class="bg-white shadow-md px-8 py-4 flex justify-between items-center relative z-20">

    <!-- Left Side -->

    <div>

        <h1 class="text-2xl font-bold text-blue-900">

            AIMSOFT IT SUPPORT CHATBOT

        </h1>

    

    </div>

    <!-- Right Side -->

    <div class="flex items-center space-x-6">

        

        <!-- User Dropdown -->

        <details class="relative">

            <summary class="list-none cursor-pointer flex items-center space-x-3">

            

                <!-- Name & Role -->
                <div class="hidden lg:block text-left">
                    <p class="font-semibold text-gray-800 leading-tight">{{ Auth::user()->name }}</p>
                    <p class="text-xs text-blue-600 font-medium">Support Agent</p>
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

</header>
