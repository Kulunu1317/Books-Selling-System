@extends('layouts.app')

@section('content')
<div class="container">
    <div class="p-4 p-md-5 mb-4 rounded-4 bg-white shadow-sm border">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
            <div>
                <h1 class="h3 mb-1 fw-bold text-dark"><i class="bi bi-book-half text-primary"></i> Book Selling System</h1>
                <p class="mb-0 text-muted">Search books by name or author and shop easily with secure OTP checkout.</p>
            </div>

            @auth
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('books.create') }}" class="btn btn-success">
                        <i class="bi bi-plus-circle"></i> Add New Book
                    </a>
                @endif
            @endauth
        </div>

        <form action="{{ route('books.search') }}" method="GET" class="row g-2 mt-3">
            <div class="col-md-10">
                <input
                    type="text"
                    name="query"
                    value="{{ request('query') }}"
                    class="form-control"
                    placeholder="Search by book name or author..."
                >
            </div>
            <div class="col-md-2 d-grid">
                <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i> Search</button>
            </div>
        </form>
    </div>

    @if($books->isEmpty())
        <div class="alert alert-info rounded-3 shadow-sm">
            <i class="bi bi-info-circle"></i> No books found. Try searching with another keyword.
        </div>
    @endif

    <div class="row g-4">
        @foreach($books as $book)
        <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
            <div class="card h-100 shadow-sm border-0 rounded-4 overflow-hidden">
                <img src="{{ asset('assets/'.$book->image_path) }}" class="card-img-top" style="height: 280px; object-fit: cover;" alt="{{ $book->name }}">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title fw-bold mb-2">{{ $book->name }}</h5>
                    <p class="text-muted mb-1"><i class="bi bi-person"></i> {{ $book->author }}</p>
                    <p class="text-muted mb-1"><i class="bi bi-geo-alt"></i> {{ $book->country }}</p>
                    <p class="text-muted mb-2"><i class="bi bi-upc-scan"></i> {{ $book->isbn }}</p>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="fw-bold text-success fs-5">${{ number_format($book->price, 2) }}</span>
                        <span class="badge {{ $book->stock_count > 0 ? 'bg-primary-subtle text-primary' : 'bg-danger-subtle text-danger' }}">
                            <i class="bi bi-box-seam"></i> Stock: {{ $book->stock_count }}
                        </span>
                    </div>

                    @auth
                        @if(auth()->user()->role === 'customer')
                            <form action="{{ route('cart.add', $book->id) }}" method="POST" class="mt-auto">
                                @csrf
                                <button type="submit" class="btn btn-outline-primary w-100" {{ $book->stock_count < 1 ? 'disabled' : '' }}>
                                    <i class="bi bi-cart-plus"></i> Add to Cart
                                </button>
                            </form>
                        @endif

                        @if(auth()->user()->role === 'admin')
                            <div class="d-flex gap-2 mt-auto">
                                <a href="{{ route('books.edit', $book->id) }}" class="btn btn-warning btn-sm flex-fill">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                                <form action="{{ route('books.destroy', $book->id) }}" method="POST" class="flex-fill">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm w-100" onclick="return confirm('Delete this book?')">
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                </form>
                            </div>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-dark mt-auto">
                            <i class="bi bi-box-arrow-in-right"></i> Login to Buy
                        </a>
                    @endauth
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection