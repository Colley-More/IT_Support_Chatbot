<x-layouts.admin>

    <div class="mb-8">

    <h1 class="text-3xl font-bold text-blue-900">

        User Details

    </h1>

    <p class="text-gray-600">

        View complete user information.

    </p>

</div>

    <div class="relative min-h-screen">

        Chatbot Logo Watermark
        <div class="absolute inset-0 flex justify-center items-center pointer-events-none">

            <img src="{{ asset('images/Chatbot_logo.png') }}"
                 class="w-[1000px] opacity-400"
                 alt="Chatbot Logo">
               </div>

        <div class="relative z-10 py-8">
            <div class="max-w-5xl mx-auto">

            <div class="bg-white rounded-xl shadow-lg overflow-hidden">

                <!-- Header -->
                <div class="bg-blue-900 text-white px-6 py-5">

                    <h3 class="text-2xl font-bold">
                        {{ $user->name }}
                    </h3>

                    <p class="text-blue-100">
                        {{ $user->email }}
                    </p>

                </div>

                <div class="p-8">

                    <!-- User Information -->

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div>
                            <label class="font-semibold text-gray-700">
                                Full Name
                            </label>

                            <p class="mt-2 text-gray-900">
                                {{ $user->name }}
                            </p>
                        </div>

                        <div>
                            <label class="font-semibold text-gray-700">
                                Email Address
                            </label>

                            <p class="mt-2 text-gray-900">
                                {{ $user->email }}
                            </p>
                        </div>

                        <div>
                            <label class="font-semibold text-gray-700">
                                Role
                            </label>

                            <p class="mt-2">

                                @if($user->role == 'admin')

                                    <span class="bg-blue-100 text-blue-900 px-3 py-1 rounded-full">
                                        Administrator
                                    </span>

                                @elseif($user->role == 'agent')

                                    <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full">
                                        Support Agent
                                    </span>

                                @else

                                    <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full">
                                        End User
                                    </span>

                                @endif

                            </p>
                        </div>

                        <div>
                            <label class="font-semibold text-gray-700">
                                Account Status
                            </label>

                            <p class="mt-2">

                                @if($user->is_active)

                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full">
                                        Active
                                    </span>

                                @else

                                    <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full">
                                        Inactive
                                    </span>

                                @endif

                            </p>
                        </div>

                        <div>
                            <label class="font-semibold text-gray-700">
                                Department
                            </label>

                            <p class="mt-2 text-gray-900">
                                {{ $user->department ?? 'Not Assigned' }}
                            </p>
                        </div>

                        <div>
                            <label class="font-semibold text-gray-700">
                                Phone Number
                            </label>

                            <p class="mt-2 text-gray-900">
                                {{ $user->phone_number ?? 'Not Provided' }}
                            </p>
                        </div>

                    </div>

                    <!-- Bio -->

                    <div class="mt-8">

                        <label class="font-semibold text-gray-700">
                            Bio
                        </label>

                        <div class="mt-2 p-4 bg-gray-50 rounded-lg">

                            {{ $user->bio ?? 'No bio available.' }}

                        </div>

                    </div>

                    <!-- Sprint 2 Modules -->

                    <div class="mt-10">

                        <h3 class="text-xl font-bold text-blue-900 mb-4">

                            Future Modules

                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                            <div class="bg-gray-100 p-5 rounded-lg">

                                <h4 class="font-bold">
                                    Tickets
                                </h4>

                                <p class="text-gray-600 mt-2">

                                    {{ $stats['tickets'] }}

                                </p>

                            </div>

                            <div class="bg-gray-100 p-5 rounded-lg">

                                <h4 class="font-bold">
                                    Assigned Tickets
                                </h4>

                                <p class="text-gray-600 mt-2">

                                    {{ $stats['assigned_tickets'] }}

                                </p>

                            </div>

                            <div class="bg-gray-100 p-5 rounded-lg">

                                <h4 class="font-bold">
                                    Knowledge Base
                                </h4>

                                <p class="text-gray-600 mt-2">

                                    {{ $stats['knowledge_base'] }}

                                </p>

                            </div>

                            <div class="bg-gray-100 p-5 rounded-lg">

                                <h4 class="font-bold">
                                    Chat Sessions
                                </h4>

                                <p class="text-gray-600 mt-2">

                                    {{ $stats['chat_sessions'] }}

                                </p>

                            </div>

                        </div>

                    </div>

                    <!-- Action Buttons -->

                    <div class="mt-10 flex justify-end gap-4">

                        <a href="{{ route('admin.users.edit', $user) }}"
                           class="bg-blue-900 hover:bg-blue-800 text-white px-6 py-2 rounded-lg">

                            Edit User

                        </a>

                        <a href="{{ route('admin.users.index') }}"
                           class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-2 rounded-lg">

                            Back

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</x-layouts.admin>


