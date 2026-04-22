@extends('admin.layouts.app')

@section('title', 'Orders')

@section('content')

<div class="card">

    <h2 style="margin-bottom:20px;">📦 All Orders</h2>

    <div style="overflow-x:auto;">
        <table>

            <thead>
                <tr>
                    <th>#</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

                @forelse($orders as $order)
                <tr>

                    <td>#{{ $order->id }}</td>

                    <td>
                        {{ $order->customer->user->name ?? 'Unknown' }}
                    </td>

                    <td>
                        {{ number_format($order->total_amount, 2) }} EGP
                    </td>

                    <td>
                        <span class="badge 
                            {{ $order->status == 'pending' ? 'badge-customer' : '' }}
                            {{ $order->status == 'accepted' ? 'badge-vendor' : '' }}
                            {{ $order->status == 'cancelled' ? 'badge-admin' : '' }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>

                    <td>
                        {{ $order->created_at->format('Y-m-d H:i') }}
                    </td>

                    <td>
                        <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" style="display:flex; gap:6px;">
                            @csrf

                            <select name="status" style="padding:5px; border-radius:6px;">
                                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="accepted" {{ $order->status == 'accepted' ? 'selected' : '' }}>Accepted</option>
                                <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                            </select>

                            <button class="btn btn-blue">Update</button>
                        </form>
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align:center; padding:20px;">
                        No orders found.
                    </td>
                </tr>
                @endforelse

            </tbody>

        </table>
    </div>

</div>

@endsection