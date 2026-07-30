<x-layouts.admin>

    <div class="space-y-6">
        
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h1 class="text-3xl font-bold tracking-tight text-slate-900 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-red-50 flex items-center justify-center text-red-600">
                        <i class="fas fa-user-plus text-lg"></i>
                    </div>
                    Create New User
                </h1>
                <p class="text-sm text-slate-500 mt-1">
                    Add a new support agent or end user to the system.
                </p>
            </div>
            
            <a href="{{ route('admin.users.index') }}" 
               class="inline-flex items-center justify-center px-4 py-2 text-sm font-semibold text-slate-700 bg-white border border-slate-300 rounded-xl hover:bg-slate-50 transition shadow-sm">
                <i class="fas fa-arrow-left mr-2"></i> Back to List
            </a>
        </div>

        <!-- Tab Form Card -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden" 
             x-data="{ activeTab: '{{ $errors->has('name') || $errors->has('email') || $errors->has('password') ? 'account' : 'account' }}' }">
            
            <!-- Tab Headers -->
            <div class="flex border-b border-slate-200 bg-slate-50/50">
                <button type="button" 
                        class="flex-1 py-4 px-6 font-semibold text-sm border-b-2 text-center transition duration-150"
                        :class="activeTab === 'account' ? 'border-blue-900 text-blue-900 bg-white' : 'border-transparent text-slate-500 hover:text-slate-700 hover:bg-slate-50/80'"
                        @click="activeTab = 'account'">
                    <i class="fas fa-id-card mr-2"></i> 1. Account Credentials
                </button>
                <button type="button" 
                        class="flex-1 py-4 px-6 font-semibold text-sm border-b-2 text-center transition duration-150"
                        :class="activeTab === 'profile' ? 'border-blue-900 text-blue-900 bg-white' : 'border-transparent text-slate-500 hover:text-slate-700 hover:bg-slate-50/80'"
                        @click="activeTab = 'profile'">
                    <i class="fas fa-user-tag mr-2"></i> 2. Role & Profile Details
                </button>
            </div>

            <!-- Form -->
            <form method="POST" action="{{ route('admin.users.store') }}" class="p-8 space-y-6">
                @csrf

                <!-- Tab 1: Account Credentials -->
                <div x-show="activeTab === 'account'" class="space-y-6" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 transform translate-y-2">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        
                        <!-- Name -->
                        <div class="space-y-1.5">
                            <label for="name" class="text-sm font-semibold text-slate-700">Full Name</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                    <i class="fas fa-user"></i>
                                </span>
                                <input type="text" 
                                       name="name" 
                                       id="name" 
                                       value="{{ old('name') }}" 
                                       class="block w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 text-sm focus:ring-2 focus:ring-blue-900 focus:border-blue-900 transition" 
     
                                       required />
                            </div>
                            @if ($errors->has('name'))
                                <p class="text-xs text-red-600 mt-1 font-medium">{{ $errors->first('name') }}</p>
                            @endif
                        </div>

                        <!-- Email -->
                        <div class="space-y-1.5">
                            <label for="email" class="text-sm font-semibold text-slate-700">Email Address</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                    <i class="fas fa-envelope"></i>
                                </span>
                                <input type="email" 
                                       name="email" 
                                       id="email" 
                                       value="{{ old('email') }}" 
                                       class="block w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 text-sm focus:ring-2 focus:ring-blue-900 focus:border-blue-900 transition" 
     
                                       required />
                            </div>
                            @if ($errors->has('email'))
                                <p class="text-xs text-red-600 mt-1 font-medium">{{ $errors->first('email') }}</p>
                            @endif
                        </div>

                        <!-- Password -->
                        <div class="space-y-1.5">
                            <label for="password" class="text-sm font-semibold text-slate-700">Password</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                    <i class="fas fa-lock"></i>
                                </span>
                                <input type="password" 
                                       name="password" 
                                       id="password" 
                                       class="block w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 text-sm focus:ring-2 focus:ring-blue-900 focus:border-blue-900 transition" 
                                       
                                       required />
                            </div>
                            @if ($errors->has('password'))
                                <p class="text-xs text-red-600 mt-1 font-medium">{{ $errors->first('password') }}</p>
                            @endif
                        </div>

                        <!-- Confirm Password -->
                        <div class="space-y-1.5">
                            <label for="password_confirmation" class="text-sm font-semibold text-slate-700">Confirm Password</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                    <i class="fas fa-check-double"></i>
                                </span>
                                <input type="password" 
                                       name="password_confirmation" 
                                       id="password_confirmation" 
                                       class="block w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 text-sm focus:ring-2 focus:ring-blue-900 focus:border-blue-900 transition" 
                                       
                                       required />
                            </div>
                        </div>

                    </div>

                    <div class="flex justify-end pt-4">
                        <button type="button" 
                                @click="activeTab = 'profile'" 
                                class="inline-flex items-center justify-center px-5 py-3 text-sm font-bold text-white bg-blue-900 hover:bg-blue-800 rounded-xl transition shadow-md">
                            Continue <i class="fas fa-arrow-right ml-2"></i>
                        </button>
                    </div>
                </div>

                <!-- Tab 2: Role & Profile Details -->
                <div x-show="activeTab === 'profile'" class="space-y-6" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 transform translate-y-2">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        
                        <!-- Role -->
                        <div class="space-y-1.5">
                            <label for="role" class="text-sm font-semibold text-slate-700">Role</label>
                            <select name="role" 
                                    id="role" 
                                    class="block w-full px-4 py-3 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 text-sm focus:ring-2 focus:ring-blue-900 focus:border-blue-900 transition" 
                                    required>
                                <option value="">Select Role</option>
                                <option value="agent" {{ old('role') === 'agent' ? 'selected' : '' }}>IT Support Agent</option>
                                <option value="user" {{ old('role') === 'user' ? 'selected' : '' }}>End User</option>
                            </select>
                            @if ($errors->has('role'))
                                <p class="text-xs text-red-600 mt-1 font-medium">{{ $errors->first('role') }}</p>
                            @endif
                        </div>

                        <!-- Status -->
                        <div class="space-y-1.5">
                            <label for="is_active" class="text-sm font-semibold text-slate-700">Account Status</label>
                            <select name="is_active" 
                                    id="is_active" 
                                    class="block w-full px-4 py-3 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 text-sm focus:ring-2 focus:ring-blue-900 focus:border-blue-900 transition">
                                <option value="1" {{ old('is_active', '1') === '1' ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ old('is_active') === '0' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>

                        <!-- Department -->
                        <div class="space-y-1.5">
                            <label for="department" class="text-sm font-semibold text-slate-700">Department</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                    <i class="fas fa-building"></i>
                                </span>
                                <input type="text" 
                                       name="department" 
                                       id="department" 
                                       value="{{ old('department') }}" 
                                       class="block w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 text-sm focus:ring-2 focus:ring-blue-900 focus:border-blue-900 transition" 
                                       placeholder="e.g. IT, HR, Finance" />
                            </div>
                        </div>

                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        
                        <!-- Phone Number -->
                        <div class="space-y-1.5">
                            <label for="phone_number" class="text-sm font-semibold text-slate-700">Phone Number</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                    <i class="fas fa-phone"></i>
                                </span>
                                <input type="text" 
                                       name="phone_number" 
                                       id="phone_number" 
                                       value="{{ old('phone_number') }}" 
                                       class="block w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 text-sm focus:ring-2 focus:ring-blue-900 focus:border-blue-900 transition" 
                                       placeholder="e.g. +254 712 345 678" />
                            </div>
                        </div>

                        <!-- Bio -->
                        <div class="space-y-1.5">
                            <label for="bio" class="text-sm font-semibold text-slate-700">User Biography</label>
                            <textarea name="bio" 
                                      id="bio" 
                                      rows="3" 
                                      class="block w-full px-4 py-2 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 text-sm focus:ring-2 focus:ring-blue-900 focus:border-blue-900 transition" 
                                      placeholder="Brief information about this user...">{{ old('bio') }}</textarea>
                        </div>

                    </div>

                    <div class="flex justify-between items-center pt-4 border-t border-slate-100">
                        <button type="button" 
                                @click="activeTab = 'account'" 
                                class="inline-flex items-center justify-center px-5 py-3 text-sm font-semibold text-slate-700 bg-white border border-slate-300 rounded-xl hover:bg-slate-50 transition shadow-sm">
                            <i class="fas fa-arrow-left mr-2"></i> Back
                        </button>
                        
                        <div class="flex gap-3">
                            <button type="submit" 
                                    class="inline-flex items-center justify-center px-6 py-3 text-sm font-bold text-white bg-gradient-to-r from-blue-900 to-blue-800 hover:from-blue-800 hover:to-blue-700 rounded-xl transition shadow-md">
                                <i class="fas fa-check mr-2"></i> Create User
                            </button>
                        </div>
                    </div>
                </div>

            </form>
        </div>

    </div>

</x-layouts.admin>
