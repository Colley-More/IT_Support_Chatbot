<x-layouts.admin>

<div class="page-header">
    <div class="container-fluid px-4 d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-users me-2"></i> User Management</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.dashboard') }}">Admin</a>
                    </li>
                    <li class="breadcrumb-item active">Users</li>
                </ol>
            </nav>
        </div>
        <a href="{{ route('admin.users.create') }}" class="btn btn-danger">
            <i class="fas fa-user-plus me-2"></i> New User
        </a>
    </div>
</div>

<div class="container-fluid px-4 pb-4">

    {{-- ── Search & Filter Bar ────────────────────────────────────── --}}
    <div class="table-card card mb-4">
        <div class="card-body py-3">
            <form method="GET" action="{{ route('admin.users.index') }}" class="row g-2 align-items-end">
                <div class="col-12 col-md-5">
                    <label class="form-label small fw-600 text-muted mb-1">Search</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="fas fa-search text-muted"></i>
                        </span>
                        <input type="text" class="form-control border-start-0 ps-0"
                               name="search" value="{{ request('search') }}"
                               placeholder="Name or email…">
                    </div>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label small fw-600 text-muted mb-1">Role</label>
                    <select name="role" class="form-select">
                        <option value="">All Roles</option>
                        <option value="admin"  {{ request('role')=='admin'  ?'selected':'' }}>Admin</option>
                        <option value="agent"  {{ request('role')=='agent'  ?'selected':'' }}>Agent</option>
                        <option value="user"   {{ request('role')=='user'   ?'selected':'' }}>User</option>
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label small fw-600 text-muted mb-1">Status</label>
                    <select name="is_active" class="form-select">
                        <option value="">All</option>
                        <option value="1" {{ request('is_active')==='1'?'selected':'' }}>Active</option>
                        <option value="0" {{ request('is_active')==='0'?'selected':'' }}>Inactive</option>
                    </select>
                </div>
                <div class="col-12 col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-dark flex-fill">
                        <i class="fas fa-filter me-1"></i> Filter
                    </button>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- ── Users Table ────────────────────────────────────────────── --}}
    <div class="table-card card">
        <div class="card-header d-flex align-items-center justify-content-between">
            <span><i class="fas fa-list me-2"></i> All Users</span>
            <span class="badge bg-secondary">{{ $users->total() }} total</span>
        </div>
        <div class="table-responsive">
            @if($users->isEmpty())
            <div class="empty-state">
                <i class="fas fa-users d-block"></i>
                <p class="mb-0">No users found.</p>
            </div>
            @else
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>User</th>
                        <th>Role</th>
                        <th>Department</th>
                        <th>Status</th>
                        <th>Joined</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr>
                        <td class="text-muted small">{{ $user->id }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar-initials bg-{{ $user->role_badge_color }}">
                                    {{ strtoupper(substr($user->name,0,2)) }}
                                </div>
                                <div>
                                    <div class="fw-600" style="font-size:.88rem;">{{ $user->name }}</div>
                                    <div class="text-muted" style="font-size:.77rem;">{{ $user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge badge-role-{{ $user->role }} rounded-pill px-2">
                                {{ $user->role_label }}
                            </span>
                        </td>
                        <td class="small text-muted">{{ $user->department ?? '—' }}</td>
                        <td>
                            @if($user->is_active)
                                <span class="badge bg-success rounded-pill px-2">Active</span>
                            @else
                                <span class="badge bg-secondary rounded-pill px-2">Inactive</span>
                            @endif
                        </td>
                        <td class="text-muted small">{{ $user->created_at->format('d M Y') }}</td>
                        <td class="text-end">
                            <div class="d-flex gap-1 justify-content-end">
                                {{-- View --}}
                                <a href="{{ route('admin.users.show', $user) }}"
                                   class="btn btn-sm btn-outline-secondary" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                {{-- Edit --}}
                                <a href="{{ route('admin.users.edit', $user) }}"
                                   class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                {{-- Toggle Status --}}
                                <form method="POST"
                                      action="{{ route('admin.users.toggle-status', $user) }}">
                                    @csrf @method('PATCH')
                                    <button type="submit"
                                            class="btn btn-sm btn-outline-{{ $user->is_active ? 'warning' : 'success' }}"
                                            title="{{ $user->is_active ? 'Deactivate' : 'Activate' }}"
                                            onclick="return confirm('{{ $user->is_active ? 'Deactivate' : 'Activate' }} this user?')">
                                        <i class="fas fa-{{ $user->is_active ? 'ban' : 'check' }}"></i>
                                    </button>
                                </form>
                                {{-- Delete --}}
                                @if($user->id !== auth()->id())
                                <form method="POST"
                                      action="{{ route('admin.users.destroy', $user) }}">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                            class="btn btn-sm btn-outline-danger" title="Delete"
                                            onclick="return confirm('Permanently delete {{ $user->name }}?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            {{-- Pagination --}}
            @if($users->hasPages())
            <div class="px-3 py-3 border-top d-flex justify-content-between align-items-center">
                <small class="text-muted">
                    Showing {{ $users->firstItem() }}–{{ $users->lastItem() }} of {{ $users->total() }}
                </small>
                {{ $users->withQueryString()->links('pagination::bootstrap-5') }}
            </div>
            @endif

            @endif
        </div>
    </div>

</div>

</x-layouts.admin>
