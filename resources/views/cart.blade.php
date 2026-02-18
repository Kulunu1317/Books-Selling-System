@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <h2 class="mb-0"><i class="bi bi-cart3 text-primary"></i> Your Shopping Cart</h2>
        <a href="{{ route('home') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Continue Shopping</a>
    </div>

    @if(session('cart'))
        <div class="table-responsive bg-white rounded-4 shadow-sm border">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Book</th>
                        <th>Price</th>
                        <th style="width: 150px;">Quantity</th>
                        <th>Subtotal</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @php $total = 0; @endphp
                    @foreach(session('cart') as $id => $details)
                        @php $subtotal = $details['price'] * $details['quantity']; $total += $subtotal; @endphp
                        <tr data-id="{{ $id }}">
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img src="{{ asset('assets/'.$details['image']) }}" width="70" height="90" class="rounded" style="object-fit:cover;" alt="{{ $details['name'] }}"/>
                                    <div>
                                        <h6 class="mb-0">{{ $details['name'] }}</h6>
                                    </div>
                                </div>
                            </td>
                            <td class="fw-semibold">${{ number_format($details['price'], 2) }}</td>
                            <td>
                                <input type="number" min="1" value="{{ $details['quantity'] }}" class="form-control quantity update-cart" />
                            </td>
                            <td class="fw-semibold text-success">${{ number_format($subtotal, 2) }}</td>
                            <td>
                                <button class="btn btn-outline-danger btn-sm remove-from-cart"><i class="bi bi-trash"></i></button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-end mt-4">
            <div class="card shadow-sm border-0 rounded-4" style="max-width: 360px; width:100%;">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-receipt"></i> Billing Summary</h5>
                    <div class="d-flex justify-content-between">
                        <span>Total</span>
                        <strong class="text-success">${{ number_format($total, 2) }}</strong>
                    </div>
                    <a href="{{ route('checkout') }}" class="btn btn-success w-100 mt-3">
                        <i class="bi bi-credit-card"></i> Go to Payment
                    </a>
                </div>
            </div>
        </div>
    @else
        <div class="alert alert-info rounded-3 shadow-sm"><i class="bi bi-info-circle"></i> Your cart is empty!</div>
    @endif
</div>

<script>
    const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    document.querySelectorAll('.update-cart').forEach((input) => {
        input.addEventListener('change', async function () {
            const row = this.closest('tr');
            const id = row.getAttribute('data-id');
            const quantity = this.value;

            const response = await fetch('{{ route('cart.update') }}', {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ id, quantity })
            });

            if (!response.ok) {
                const data = await response.json();
                alert(data.message || 'Unable to update cart.');
            }

            window.location.reload();
        });
    });

    document.querySelectorAll('.remove-from-cart').forEach((button) => {
        button.addEventListener('click', async function (e) {
            e.preventDefault();
            if (!confirm('Are you sure you want to remove this book?')) {
                return;
            }

            const row = this.closest('tr');
            const id = row.getAttribute('data-id');

            await fetch('{{ route('cart.remove') }}', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ id })
            });

            window.location.reload();
        });
    });
</script>
@endsection