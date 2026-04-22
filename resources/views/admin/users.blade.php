@extends('admin.layouts.app')

@section('title', 'Users')

@section('content')

<div class="card">

    <h2 style="margin-bottom:20px;">👥 User Management</h2>

    @if(session('success'))
        <div style="background:#dcfce7; color:#166534; padding:10px; border-radius:8px; margin-bottom:15px;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="background:#fee2e2; color:#991b1b; padding:10px; border-radius:8px; margin-bottom:15px;">
            {{ session('error') }}
        </div>
    @endif

    <div style="overflow-x:auto;">
        <table>

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

                @foreach($users as $user)
                <tr>

                    <td>{{ $user->id }}</td>

                    <td style="font-weight:500;">
                        {{ $user->name }}
                    </td>

                    <td>
                        {{ $user->email }}
                    </td>

                    <td>
                        <span class="badge 
                            {{ $user->role == 'admin' ? 'badge-admin' : '' }}
                            {{ $user->role == 'vendor' ? 'badge-vendor' : '' }}
                            {{ $user->role == 'customer' ? 'badge-customer' : '' }}">
                            {{ ucfirst($user->role) }}
                        </span>
                    </td>

                    <td>
                        @if(auth()->id() !== $user->id)
                        <form method="POST" action="{{ route('admin.users.role', $user) }}" style="display:flex; gap:6px;">
                            @csrf

                            <select name="role" style="padding:6px; border-radius:6px;">
                                <option value="customer" @selected($user->role === 'customer')>Customer</option>
                                <option value="vendor" @selected($user->role === 'vendor')>Vendor</option>
                                <option value="admin" @selected($user->role === 'admin')>Admin</option>
                            </select>

                            <button type="submit" class="btn btn-blue">
                                Update
                            </button>
                        </form>
                        @else
                            <span style="color:#9ca3af;">Current Admin</span>
                        @endif
                    </td>

                </tr>
                @endforeach

            </tbody>

        </table>
    </div>

</div>

@endsection