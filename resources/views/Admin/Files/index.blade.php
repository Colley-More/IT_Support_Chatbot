<x-layouts.admin>

    <div class="mb-8">

    <h1 class="text-3xl font-bold text-blue-900">

        User Management

    </h1>

    <p class="text-gray-600">

        Manage administrators, support agents and end users.

    </p>

</div>

    <div class="relative min-h-screen bg-gray-100">

        Chatbot Logo Watermark
        <div class="absolute inset-0 flex justify-center items-center pointer-events-none">

            <img src="{{ asset('images/Chatbot_logo.png') }}"
                 class="w-[900px] opacity-10"
                 alt="Chatbot Logo">
               </div>

        <div class="relative z-10 py-8">
            <div class="max-w-7xl mx-auto px-6">

            {{-- Success Message --}}
            @if(session('success'))
                <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Error Message --}}
            @if(session('error'))
                <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Search & Filters --}}
            <div class="bg-white rounded-lg shadow p-6 mb-6">

                <form method="GET"
                      action="{{ route('admin.users.index') }}">

                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

                        {{-- Search --}}
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Search name or email..."
                            class="rounded border-gray-300 w-full">

                        {{-- Role --}}
                        <select
                            name="role"
                            class="rounded border-gray-300">

                            <option value="">All Roles</option>

                            <option value="admin"
                                @selected(request('role')=='admin')>
                                Administrator
                            </option>

                            <option value="agent"
                                @selected(request('role')=='agent')>
                                Support Agent
                            </option>

                            <option value="user"
                                @selected(request('role')=='user')>
                                End User
                            </option>

                        </select>

                        {{-- Status --}}
                        <select
                            name="is_active"
                            class="rounded border-gray-300">

                            <option value="">All Status</option>

                            <option value="1"
                                @selected(request('is_active')==='1')>
                                Active
                            </option>

                            <option value="0"
                                @selected(request('is_active')==='0')>
                                Inactive
                            </option>

                        </select>

                        {{-- Search Button --}}
                        <button
                            class="bg-red-600 hover:bg-red-700 text-white rounded px-4 py-2">

                            Search

                        </button>

                    </div>

                </form>

            </div>

            {{-- Users Table --}}
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">

                <table class="min-w-full">

                    <thead class="bg-blue-900 text-white">

                        <tr>

                            <th class="px-6 py-3 text-left">
                                Name
                            </th>

                            <th class="px-6 py-3 text-left">
                                Email
                            </th>

                            <th class="px-6 py-3 text-left">
                                Role
                            </th>

                            <th class="px-6 py-3 text-left">
                                Status
                            </th>

                            <th class="px-6 py-3 text-center">
                                Actions
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($users as $user)

                        <tr class="border-b hover:bg-gray-50">

                            <td class="px-6 py-4">

                                {{ $user->name }}

                            </td>

                            <td class="px-6 py-4">

                                {{ $user->email }}

                            </td>

                            <td class="px-6 py-4">

                                @if($user->role=='admin')

                                    <span class="bg-blue-100 text-blue-900 px-3 py-1 rounded-full text-sm">

                                        Administrator

                                    </span>

                                @elseif($user->role=='agent')

                                    <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm">

                                        Support Agent

                                    </span>

                                @else

                                    <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">

                                        End User

                                    </span>

                                @endif

                            </td>

                            <td class="px-6 py-4">

                                @if($user->is_active)

                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full">

                                        Active

                                    </span>

                                @else

                                    <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full">

                                        Inactive

                                    </span>

                                @endif

                            </td>

                            <td class="px-6 py-4">

                                <div class="flex justify-center gap-2">

                                    {{-- Edit --}}
                                    <a href="{{ route('admin.users.edit',$user) }}"
                                       class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-2 rounded">

                                        Edit

                                    </a>

                                    {{-- Toggle Status --}}
                                    @if($user->role!='admin')

                                    <form
                                        action="{{ route('admin.users.toggle-status',$user) }}"
                                        method="POST">

                                        @csrf

                                        @method('PATCH')

                                        <button
                                            class="bg-indigo-600 hover:bg-indigo-700 text-white px-3 py-2 rounded">

                                            {{ $user->is_active ? 'Deactivate' : 'Activate' }}

                                        </button>

                                    </form>

                                    @endif

                                    {{-- Delete --}}
                                    @if($user->role!='admin')

                                    <form
                                        action="{{ route('admin.users.destroy',$user) }}"
                                        method="POST"
                                        onsubmit="return confirm('Delete this user?')">

                                        @csrf

                                        @method('DELETE')

                                        <button
                                            class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded">

                                            Delete

                                        </button>

                                    </form>

                                    @endif

                                </div>

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="5"
                                class="text-center py-8 text-gray-500">

                                No users found.

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Pagination --}}
            <div class="mt-6">

                {{ $users->links() }}

            </div>

        </div>

    </div>

</x-layouts.admin>

