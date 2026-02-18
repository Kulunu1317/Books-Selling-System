@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <h2 class="mb-0"><i class="bi bi-clipboard-data text-success"></i> Customer Payment History</h2>
        <a href="{{ route('home') }}" class="btn btn-outline-secondary"><i class="bi bi-house"></i> Back to Home</a>
    </div>

    @if($orders->count())
        <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#Order</th>
                            <th>Customer</th>
                            <th>Address</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Books</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                            <tr>
                                <td class="fw-semibold">#{{ $order->id }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $order->user->name ?? 'N/A' }}</div>
                                    <small class="text-muted">{{ $order->user->email ?? 'N/A' }}</small>
                                </td>
                                <td>
                                    <div>{{ $order->recipient_name }}</div>
                                    <small class="text-muted">{{ $order->address }} ({{ $order->postal_code }})</small>
                                </td>
                                <td class="text-success fw-bold">${{ number_format($order->total_price, 2) }}</td>
                                <td>
                                    <span class="badge bg-success-subtle text-success text-uppercase">{{ $order->status }}</span>
                                </td>
                                <td>
                                    @foreach($order->items as $item)
                                        <div class="small mb-1">
                                            <i class="bi bi-book"></i>
                                            {{ $item->book->name ?? 'Deleted Book' }} x {{ $item->quantity }}
                                        </div>
                                    @endforeach
                                </td>
                                <td>{{ $order->created_at->format('d M Y, h:i A') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3">
            {{ $orders->links() }}
        </div>
    @else
        <div class="alert alert-info rounded-3 shadow-sm">
            <i class="bi bi-info-circle"></i> No payments found yet.
        </div>
    @endif
</div>
@endsection
