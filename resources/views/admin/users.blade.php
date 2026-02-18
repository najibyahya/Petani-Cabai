@extends('layouts.app')

@section('title', 'Admin - Kelola User')

@push('styles')
<style>
    body { background: #1a1d2e; }
    
    .admin-container {
        background: #22253a;
        border-radius: 15px;
        padding: 30px;
        margin: 30px auto;
        max-width: 1200px;
        color: white;
    }

    .admin-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 2px solid #2d3149;
    }

    .admin-nav {
        display: flex;
        gap: 15px;
    }

    .admin-nav a, .admin-nav button {
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        border: none;
        cursor: pointer;
        font-weight: 600;
    }

    .admin-nav a.active, .admin-nav button.active {
        background: #667eea;
        color: white;
    }

    .admin-nav a:not(.active), .admin-nav button:not(.active) {
        background: #2d3149;
        color: #a5a8b8;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: #2d3149;
        padding: 20px;
        border-radius: 10px;
    }

    .stat-card h3 {
        font-size: 14px;
        color: #a5a8b8;
        margin-bottom: 10px;
    }

    .stat-card .value {
        font-size: 32px;
        font-weight: bold;
        color: #667eea;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th, td {
        padding: 15px;
        text-align: left;
        border-bottom: 1px solid #2d3149;
    }

    th {
        background: #2d3149;
        color: #a5a8b8;
        font-weight: 600;
    }

    .badge {
        padding: 5px 10px;
        border-radius: 5px;
        font-size: 12px;
        font-weight: 600;
    }

    .badge-admin {
        background: #667eea;
        color: white;
    }

    .badge-user {
        background: #27ae60;
        color: white;
    }

    .badge-active {
        background: #27ae60;
        color: white;
    }

    .badge-inactive {
        background: #e74c3c;
        color: white;
    }

    .btn-action {
        padding: 6px 12px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 12px;
        margin-right: 5px;
    }

    .btn-toggle {
        background: #f39c12;
        color: white;
    }

    .btn-reset {
        background: #e74c3c;
        color: white;
    }
</style>
@endpush

@section('content')
<div class="admin-container">
    <div class="admin-header">
        <h1>🛠️ Admin Panel</h1>
        <div class="admin-nav">
            <a href="{{ route('admin.users') }}" class="active">Users</a>
            <a href="{{ route('admin.persona') }}">AI Persona</a>
            <a href="{{ route('admin.chat') }}">Chat</a>
            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" style="background: #e74c3c; color: white;">Logout</button>
            </form>
        </div>
    </div>

    <!-- Stats -->
    <div class="stats-grid">
        <div class="stat-card">
            <h3>Total Users</h3>
            <div class="value">{{ $stats['total_users'] }}</div>
        </div>
        <div class="stat-card">
            <h3>Active Users</h3>
            <div class="value">{{ $stats['active_users'] }}</div>
        </div>
        <div class="stat-card">
            <h3>Conversations</h3>
            <div class="value">{{ $stats['total_conversations'] }}</div>
        </div>
        <div class="stat-card">
            <h3>Total Messages</h3>
            <div class="value">{{ $stats['total_messages'] }}</div>
        </div>
    </div>

    <!-- Users Table -->
    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th>Status</th>
                <th>Terdaftar</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        <span class="badge badge-{{ strtolower($user->role) }}">
                            {{ $user->role }}
                        </span>
                    </td>
                    <td>
                        <span class="badge badge-{{ strtolower($user->status) }}">
                            {{ $user->status }}
                        </span>
                    </td>
                    <td>{{ $user->created_at->format('d M Y') }}</td>
                    <td>
                        @if($user->id !== Auth::id())
                            <form action="{{ route('admin.users.toggle', $user->id) }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn-action btn-toggle">Toggle</button>
                            </form>

                            <form action="{{ route('admin.users.reset', $user->id) }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn-action btn-reset" 
                                        onclick="return confirm('Reset password user ini?')">
                                    Reset Password
                                </button>
                            </form>
                        @else
                            <span style="color: #666;">-</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 20px;">
        {{ $users->links() }}
    </div>
</div>
@endsection
