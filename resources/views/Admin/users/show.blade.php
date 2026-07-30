<x-layouts.admin>

<div class="page-header">
    <div class="container-fluid px-4 d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-user me-2"></i> User Profile</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}">Users</a></li>
                    <li class="breadcrumb-item active">{{ $user->name }}</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-outline-light btn-sm">
                <i class="fas fa-edit me-1"></i> Edit
            </a>
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-light btn-sm">
                <i class="fas fa-arrow-left me-1"></i> Back
            </a>
        </div>
    </div>
</div>

<div class="container-fluid px-4 pb-4">
    <div class="row g-3">

        {{-- ── Profile Card ──────────────────────────────────────────── --}}
        <div class="col-12 col-md-4 col-xl-3">
            <div class="table-card card">
                <div class="card-body text-center py-4">
                    {{-- Avatar --}}
                    <div class="avatar-initials mx-auto mb-3 bg-{{ $user->role_badge_color }}"
                         style="width:72px;height:72px;font-size:1.6rem;border-radius:50%;">
                        {{ strtoupper(substr($user->name,0,2)) }}
                    </div>
                    <h5 class="fw-700 mb-1" style="font-size:1rem;">{{ $user->name }}</h5>
                    <p class="text-muted mb-2" style="font-size:.82rem;">{{ $user->email }}</p>
                    <span class="badge badge-role-{{ $user->role }} rounded-pill px-3 py-1 mb-3">
                        {{ $user->role_label }}
                    </span>
                    <br>
                    @if($user->is_active)
                        <span class="badge bg-success rounded-pill px-3 py-1">
                            <i class="fas fa-circle me-1" style="font-size:.55rem;"></i> Active
                        </span>
                    @else
                        <span class="badge bg-secondary rounded-pill px-3 py-1">
                            <i class="fas fa-circle me-1" style="font-size:.55rem;"></i> Inactive
                        </span>
                    @endif
                </div>
                <div class="card-body border-top pt-3">
                    <ul class="list-unstyled mb-0" style="font-size:.85rem;">
                        @if($user->department)
                        <li class="mb-2">
                            <i class="fas fa-building text-muted me-2" style="width:16px;"></i>
                            {{ $user->department }}
                        </li>
                        @endif
                        @if($user->phone_number)
                        <li class="mb-2">
                            <i class="fas fa-phone text-muted me-2" style="width:16px;"></i>
                            {{ $user->phone_number }}
                        </li>
                        @endif
                        <li class="mb-2">
                            <i class="fas fa-calendar-alt text-muted me-2" style="width:16px;"></i>
                            Joined {{ $user->created_at->format('d M Y') }}
                        </li>
                        @if($user->last_login_at)
                        <li>
                            <i class="fas fa-sign-in-alt text-muted me-2" style="width:16px;"></i>
                            Last login {{ $user->last_login_at->diffForHumans() }}
                        </li>
                        @endif
                    </ul>
                </div>
                @if($user->bio)
                <div class="card-body border-top pt-3">
                    <p class="text-muted mb-0" style="font-size:.83rem;">{{ $user->bio }}</p>
                </div>
                @endif

                {{-- Danger Zone --}}
                @if($user->id !== auth()->id())
                <div class="card-body border-top pt-3">
                    <p class="small fw-600 text-danger mb-2">Danger Zone</p>
                    <div class="d-flex gap-2 flex-wrap">
                        {{-- Toggle status --}}
                        <form method="POST" action="{{ route('admin.users.toggle-status', $user) }}">
                            @csrf @method('PATCH')
                            <button type="submit"
                                    class="btn btn-sm btn-outline-{{ $user->is_active ? 'warning' : 'success' }}"
                                    onclick="return confirm('{{ $user->is_active ? 'Deactivate' : 'Activate' }} this user?')">
                                <i class="fas fa-{{ $user->is_active ? 'ban' : 'check' }} me-1"></i>
                                {{ $user->is_active ? 'Deactivate' : 'Activate' }}
                            </button>
                        </form>
                        {{-- Delete --}}
                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                    onclick="return confirm('Permanently delete {{ $user->name }}? This cannot be undone.')">
                                <i class="fas fa-trash me-1"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
                @endif
            </div>
        </div>

        {{-- ── Stats ─────────────────────────────────────────────────── --}}
        <div class="col-12 col-md-8 col-xl-9">
            <div class="row g-3 mb-3">
                <div class="col-6 col-md-4">
                    <div class="stat-card card p-3 text-center">
                        <div class="stat-number text-dark">{{ $stats['totalTickets'] }}</div>
                        <div class="stat-label">Total Tickets</div>
                    </div>
                </div>
                <div class="col-6 col-md-4">
                    <div class="stat-card card p-3 text-center">
                        <div class="stat-number" style="color:#dc3545;">{{ $stats['openTickets'] }}</div>
                        <div class="stat-label">Open Tickets</div>
                    </div>
                </div>
                <div class="col-6 col-md-4">
                    <div class="stat-card card p-3 text-center">
                        <div class="stat-number" style="color:#22c55e;">{{ $stats['closedTickets'] }}</div>
                        <div class="stat-label">Closed Tickets</div>
                    </div>
                </div>
                @if($user->role === 'agent')
                <div class="col-6 col-md-4">
                    <div class="stat-card card p-3 text-center">
                        <div class="stat-number" style="color:#8b5cf6;">{{ $stats['assignedTickets'] }}</div>
                        <div class="stat-label">Assigned Tickets</div>
                    </div>
                </div>
                @endif
                <div class="col-6 col-md-4">
                    <div class="stat-card card p-3 text-center">
                        <div class="stat-number" style="color:#0ea5e9;">{{ $stats['chatSessions'] }}</div>
                        <div class="stat-label">Chat Sessions</div>
                    </div>
                </div>
                <div class="col-6 col-md-4">
                    <div class="stat-card card p-3 text-center">
                        <div class="stat-number" style="color:#0a1628;">{{ $stats['knowledgeBaseArticles'] }}</div>
                        <div class="stat-label">KB Articles</div>
                    </div>
                </div>
            </div>

            {{-- Account Details --}}
            <div class="table-card card">
                <div class="card-header">
                    <i class="fas fa-info-circle me-2"></i> Account Details
                </div>
                <div class="card-body p-0">
                    <table class="table mb-0" style="font-size:.88rem;">
                        <tbody>
                            <tr>
                                <th class="ps-4 py-3 text-muted fw-600" style="width:35%;background:#f8f9fa;">User ID</th>
                                <td class="py-3">#{{ $user->id }}</td>
                            </tr>
                            <tr>
                                <th class="ps-4 py-3 text-muted fw-600" style="background:#f8f9fa;">Name</th>
                                <td class="py-3">{{ $user->name }}</td>
                            </tr>
                            <tr>
                                <th class="ps-4 py-3 text-muted fw-600" style="background:#f8f9fa;">Email</th>
                                <td class="py-3">{{ $user->email }}</td>
                            </tr>
                            <tr>
                                <th class="ps-4 py-3 text-muted fw-600" style="background:#f8f9fa;">Role</th>
                                <td class="py-3">
                                    <span class="badge badge-role-{{ $user->role }} rounded-pill px-2">
                                        {{ $user->role_label }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th class="ps-4 py-3 text-muted fw-600" style="background:#f8f9fa;">Status</th>
                                <td class="py-3">
                                    @if($user->is_active)
                                        <span class="badge bg-success rounded-pill px-2">Active</span>
                                    @else
                                        <span class="badge bg-secondary rounded-pill px-2">Inactive</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th class="ps-4 py-3 text-muted fw-600" style="background:#f8f9fa;">Department</th>
                                <td class="py-3">{{ $user->department ?? '—' }}</td>
                            </tr>
                            <tr>
                                <th class="ps-4 py-3 text-muted fw-600" style="background:#f8f9fa;">Phone</th>
                                <td class="py-3">{{ $user->phone_number ?? '—' }}</td>
                            </tr>
                            <tr>
                                <th class="ps-4 py-3 text-muted fw-600" style="background:#f8f9fa;">Joined</th>
                                <td class="py-3">{{ $user->created_at->format('d M Y, H:i') }}</td>
                            </tr>
                            <tr>
                                <th class="ps-4 py-3 text-muted fw-600" style="background:#f8f9fa;">Last Login</th>
                                <td class="py-3">{{ $user->last_login_at ? $user->last_login_at->format('d M Y, H:i') : '—' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

</x-layouts.admin>
