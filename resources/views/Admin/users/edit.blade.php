<x-layouts.admin>

    <div class="relative min-h-screen bg-gray-100">

        <!-- Chatbot Logo Watermark -->
        <div class="absolute inset-0 flex items-center justify-center pointer-events-none">

            <img src="{{ asset('images/Chatbot_logo.png') }}"
                 class="w-[700px] opacity-5"
                 alt="Chatbot Logo">

        </div>

        <div class="relative z-10">

            <!-- Page Header -->
            <div class="container-fluid px-4 pt-4">

                <div class="d-flex justify-content-between align-items-center mb-4">

                    <div>

                        <h1 class="fw-bold text-primary">

                            <i class="fas fa-user-edit text-danger me-2"></i>

                            Edit User

                        </h1>

                        <nav>

                            <ol class="breadcrumb">

                                <li class="breadcrumb-item">
                                    <a href="{{ route('admin.dashboard') }}">
                                        Dashboard
                                    </a>
                                </li>

                                <li class="breadcrumb-item">
                                    <a href="{{ route('admin.users.index') }}">
                                        User Management
                                    </a>
                                </li>

                                <li class="breadcrumb-item active">
                                    Edit User
                                </li>

                            </ol>

                        </nav>

                    </div>

                </div>

                <!-- Information Card -->

                <div class="card shadow-sm border-0 mb-4">

                    <div class="card-body">

                        <h4 class="text-primary">

                            Update User Information

                        </h4>

                        <p class="text-muted mb-0">

                            Modify the selected user's account information.

                        </p>

                    </div>

                </div>

                <div class="row justify-content-center">

                    <div class="col-lg-8">

                        <div class="card shadow border-0">

                            <div class="card-header bg-primary text-white">

                                <h5 class="mb-0">

                                    User Details

                                </h5>

                            </div>

                            <div class="card-body">

                                <form method="POST"
                                      action="{{ route('admin.users.update',$user) }}">

                                    @csrf
                                    @method('PUT')

                                    <div class="row">

                                        <!-- Name -->

                                        <div class="col-md-6 mb-3">

                                            <label class="form-label">

                                                Full Name

                                            </label>

                                            <input
                                                type="text"
                                                name="name"
                                                value="{{ old('name',$user->name) }}"
                                                class="form-control @error('name') is-invalid @enderror"
                                                required>

                                            @error('name')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                            @enderror

                                        </div>

                                        <!-- Email -->

                                        <div class="col-md-6 mb-3">

                                            <label class="form-label">

                                                Email Address

                                            </label>

                                            <input
                                                type="email"
                                                name="email"
                                                value="{{ old('email',$user->email) }}"
                                                class="form-control @error('email') is-invalid @enderror"
                                                required>

                                            @error('email')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                            @enderror

                                        </div>

                                        <!-- Password -->

                                        <div class="col-md-6 mb-3">

                                            <label class="form-label">

                                                New Password

                                            </label>

                                            <input
                                                type="password"
                                                name="password"
                                                class="form-control @error('password') is-invalid @enderror">

                                            <small class="text-muted">

                                                Leave blank to keep current password.

                                            </small>

                                            @error('password')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                            @enderror

                                        </div>

                                        <!-- Confirm Password -->

                                        <div class="col-md-6 mb-3">

                                            <label class="form-label">

                                                Confirm Password

                                            </label>

                                            <input
                                                type="password"
                                                name="password_confirmation"
                                                class="form-control">

                                        </div>

                                        <!-- Role -->

                                        <div class="col-md-4 mb-3">

                                            <label class="form-label">

                                                Role

                                            </label>

                                            <select
                                                name="role"
                                                class="form-select"
                                                required>

                                                <option value="admin"
                                                    {{ old('role',$user->role)=='admin'?'selected':'' }}>
                                                    Administrator
                                                </option>

                                                <option value="agent"
                                                    {{ old('role',$user->role)=='agent'?'selected':'' }}>
                                                    IT Support Agent
                                                </option>

                                                <option value="user"
                                                    {{ old('role',$user->role)=='user'?'selected':'' }}>
                                                    End User
                                                </option>

                                            </select>

                                        </div>

                                        <!-- Status -->

                                        <div class="col-md-4 mb-3">

                                            <label class="form-label">

                                                Status

                                            </label>

                                            <select
                                                name="is_active"
                                                class="form-select">

                                                <option value="1"
                                                    {{ old('is_active',$user->is_active)=='1'?'selected':'' }}>
                                                    Active
                                                </option>

                                                <option value="0"
                                                    {{ old('is_active',$user->is_active)=='0'?'selected':'' }}>
                                                    Inactive
                                                </option>

                                            </select>

                                        </div>

                                        <!-- Department -->

                                        <div class="col-md-4 mb-3">

                                            <label class="form-label">

                                                Department

                                            </label>

                                            <input
                                                type="text"
                                                name="department"
                                                value="{{ old('department',$user->department) }}"
                                                class="form-control">

                                        </div>

                                        <!-- Phone -->

                                        <div class="col-md-6 mb-3">

                                            <label class="form-label">

                                                Phone Number

                                            </label>

                                            <input
                                                type="text"
                                                name="phone_number"
                                                value="{{ old('phone_number',$user->phone_number) }}"
                                                class="form-control">

                                        </div>

                                        <!-- Bio -->

                                        <div class="col-md-6 mb-3">

                                            <label class="form-label">

                                                Bio

                                            </label>

                                            <textarea
                                                name="bio"
                                                rows="3"
                                                class="form-control">{{ old('bio',$user->bio) }}</textarea>

                                        </div>

                                    </div>

                                    <hr>

                                    <div class="d-flex justify-content-end gap-2">

                                        <a href="{{ route('admin.users.index') }}"
                                           class="btn btn-secondary">

                                            Cancel

                                        </a>

                                        <button
                                            type="submit"
                                            class="btn btn-primary">

                                            <i class="fas fa-save me-2"></i>

                                            Update User

                                        </button>

                                    </div>

                                </form>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</x-layouts.admin>
