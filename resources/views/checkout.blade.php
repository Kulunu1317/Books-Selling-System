@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-primary text-white py-3">
                    <i class="bi bi-shield-lock"></i> Secure Checkout
                </div>
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3"><i class="bi bi-geo-alt"></i> Shipping Details</h5>

                    <form action="{{ route('otp.send') }}" method="POST" class="mb-4">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', session('checkout_data.name')) }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <textarea name="address" class="form-control @error('address') is-invalid @enderror" rows="3" required>{{ old('address', session('checkout_data.address')) }}</textarea>
                            @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Postal Code</label>
                            <input type="text" name="postal_code" class="form-control @error('postal_code') is-invalid @enderror" value="{{ old('postal_code', session('checkout_data.postal_code')) }}" required>
                            @error('postal_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <button class="btn btn-primary w-100">
                            <i class="bi bi-envelope-check"></i> Send OTP to {{ auth()->user()->email }}
                        </button>
                    </form>

                    @if(session('otp_sent'))
                        <div class="alert alert-info rounded-3">
                            <i class="bi bi-info-circle"></i> A 6-digit OTP has been sent to {{ auth()->user()->email }}.
                        </div>

                        <form action="{{ route('otp.verify') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Enter OTP Code</label>
                                <input type="text" name="otp" class="form-control @error('otp') is-invalid @enderror" placeholder="Enter 6-digit code" required>
                                @error('otp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <button type="submit" class="btn btn-success w-100">
                                <i class="bi bi-patch-check"></i> Confirm Payment & Purchase
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body">
                    <h5 class="fw-bold mb-3"><i class="bi bi-receipt"></i> Order Summary</h5>

                    @foreach($cart as $item)
                        <div class="d-flex justify-content-between mb-2">
                            <span>{{ $item['name'] }} x {{ $item['quantity'] }}</span>
                            <span>${{ number_format($item['price'] * $item['quantity'], 2) }}</span>
                        </div>
                    @endforeach

                    <hr>
                    <div class="d-flex justify-content-between align-items-center">
                        <strong>Total</strong>
                        <strong class="text-success">${{ number_format($total, 2) }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection