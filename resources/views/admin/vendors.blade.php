@extends('admin.layouts.app')

@section('title', 'Vendors')

@section('content')

<div class="card">

    <h2 style="margin-bottom:20px;">🏪 Vendor Management</h2>

    @if(session('success'))
        <div style="background:#dcfce7; color:#166534; padding:10px; border-radius:8px; margin-bottom:15px;">
            {{ session('success') }}
        </div>
    @endif

    <div style="overflow-x:auto;">
        <table>

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Kitchen</th>
                    <th>Owner</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

                @foreach($vendors as $vendor)
                <tr>

                    <td>{{ $vendor->id }}</td>

                    <td style="font-weight:500;">
                        {{ $vendor->kitchen_name }}
                    </td>

                    <td>
                        {{ $vendor->user->name ?? '—' }}
                    </td>

                    <td>
                        <span class="badge 
                            {{ $vendor->status == 'approved' ? 'badge-vendor' : '' }}
                            {{ $vendor->status == 'pending' ? 'badge-customer' : '' }}
                            {{ $vendor->status == 'suspended' ? 'badge-admin' : '' }}">
                            {{ ucfirst($vendor->status) }}
                        </span>
                    </td>

                    <td>
                        <div style="display:flex; gap:6px;">

                            @if($vendor->status === 'pending')
                                <form method="POST" action="{{ route('admin.vendors.approve', $vendor) }}">
                                    @csrf
                                    <button class="btn btn-blue">Approve</button>
                                </form>
                            @endif

                            @if($vendor->status === 'approved')
                                <form method="POST" action="{{ route('admin.vendors.suspend', $vendor) }}">
                                    @csrf
                                    <button class="btn" style="background:#ef4444; color:white;">Suspend</button>
                                </form>
                            @endif

                        </div>
                    </td>

                </tr>
                @endforeach

            </tbody>

        </table>
    </div>

</div>

@endsection