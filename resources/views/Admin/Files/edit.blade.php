<x-layouts.admin>

    <div class="mb-8">

    <h1 class="text-3xl font-bold text-blue-900">

        Edit User

    </h1>

    <p class="text-gray-600">

        Update user information.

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
            

        <div class="max-w-4xl mx-auto">

            <div class="bg-white rounded-xl shadow-lg">

                <div class="bg-blue-900 text-white px-6 py-4 rounded-t-xl">
                    <h3 class="text-xl font-semibold">
                        Edit User Details
                    </h3>
                </div>

                <div class="p-8">

                    @if ($errors->any())
                        <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">

                            <strong>Please correct the following errors:</strong>

                            <ul class="list-disc list-inside mt-2">

                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach

                            </ul>

                        </div>
                    @endif
                     <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <form method="POST"
                          action="{{ route('admin.users.update', $user) }}">

                        @csrf
                        @method('PUT')
                    </form>
                    </div>

                        <!-- Name -->
                        <div class="mb-5">

                            <label class="block font-semibold mb-2">
                                Full Name
                            </label>

                            <input
                                type="text"
                                name="name"
                                value="{{ old('name', $user->name) }}"
                                class="w-full rounded-lg border-gray-300"
                                required>

                        </div>

                        <!-- Email -->
                        <div class="mb-5">

                            <label class="block font-semibold mb-2">
                                Email Address
                            </label>

                            <input
                                type="email"
                                name="email"
                                value="{{ old('email', $user->email) }}"
                                class="w-full rounded-lg border-gray-300"
                                required>

                        </div>

                        <!-- Password -->
                        <div class="mb-5">

                            <label class="block font-semibold mb-2">
                                New Password
                            </label>

                            <input
                                type="password"
                                name="password"
                                class="w-full rounded-lg border-gray-300">

                            <p class="text-sm text-gray-500 mt-1">
                                Leave blank if you do not want to change the password.
                            </p>

                        </div>

                        <!-- Confirm Password -->
                        <div class="mb-5">

                            <label class="block font-semibold mb-2">
                                Confirm New Password
                            </label>

                            <input
                                type="password"
                                name="password_confirmation"
                                class="w-full rounded-lg border-gray-300">

                        </div>

                        <!-- Role -->
                        <div class="mb-5">

                            <label class="block font-semibold mb-2">
                                User Role
                            </label>

                            <select
                                name="role"
                                class="w-full rounded-lg border-gray-300"
                                required>

                                <option value="user"
                                    {{ old('role', $user->role) == 'user' ? 'selected' : '' }}>
                                    End User
                                </option>

                                <option value="agent"
                                    {{ old('role', $user->role) == 'agent' ? 'selected' : '' }}>
                                    Support Agent
                                </option>

                            </select>

                        </div>

                        <!-- Department -->
                        <div class="mb-5">

                            <label class="block font-semibold mb-2">
                                Department
                            </label>

                            <input
                                type="text"
                                name="department"
                                value="{{ old('department', $user->department) }}"
                                class="w-full rounded-lg border-gray-300">

                        </div>

                        <!-- Phone -->
                        <div class="mb-5">

                            <label class="block font-semibold mb-2">
                                Phone Number
                            </label>

                            <input
                                type="text"
                                name="phone_number"
                                value="{{ old('phone_number', $user->phone_number) }}"
                                class="w-full rounded-lg border-gray-300">

                        </div>

                        <!-- Bio -->
                        <div class="mb-5">

                            <label class="block font-semibold mb-2">
                                Bio
                            </label>

                            <textarea
                                name="bio"
                                rows="4"
                                class="w-full rounded-lg border-gray-300">{{ old('bio', $user->bio) }}</textarea>

                        </div>

                        <!-- Active -->
                        <div class="mb-8">

                            <label class="inline-flex items-center">

                                <input
                                    type="checkbox"
                                    name="is_active"
                                    value="1"
                                    class="rounded"
                                    {{ old('is_active', $user->is_active) ? 'checked' : '' }}>

                                <span class="ml-2">
                                    Active Account
                                </span>

                            </label>

                        </div>

                        <!-- Buttons -->
                        <div class="flex justify-end gap-4">

                            <a href="{{ route('admin.users.index') }}"
                               class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg">

                                Cancel

                            </a>

                            <button
                                type="submit"
                                class="bg-blue-900 hover:bg-blue-800 text-white px-6 py-2 rounded-lg">

                                Update User

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</x-layouts.admin>
