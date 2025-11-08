<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Daftar Manga</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .form-check-input:checked {
            background-color: #ff6600;
            border-color: #ff6600;
        }
        .form-check-label {
            cursor: pointer;
        }
        .form-check-label:hover {
            opacity: 0.85;
        }
        .price-old {
            text-decoration: line-through;
            color: grey;
            font-size: 0.9rem;
        }
        .btn-orange {
            background-color: #ff6600;
            color: white;
            border: none;
        }
        .btn-orange:hover {
            background-color: #e65c00;
            color: white;
        }
        .btn-pagination {
            margin: 0 5px;
            background-color: transparent;
            color: #ff6600;
            border: none;
        }
        .btn-pagination:hover {
            color: #e65c00;
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <div class="row">
            <!-- Sidebar Filter - Availability -->
            <div class="col-md-3 mb-4">
                <div class="bg-white p-3 rounded shadow-sm border">
                    <h6 class="mb-3 fw-bold text-uppercase">Availability</h6>
                    <form method="GET" action="{{ route('manga') }}">
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="availability" value="Ready Stock" id="readyStock" {{ request('availability') == 'Ready Stock' ? 'checked' : '' }}>
                            <label class="form-check-label" for="readyStock"> Ready Stock </label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="availability" value="Pre Order" id="preOrder" {{ request('availability') == 'Pre Order' ? 'checked' : '' }}>
                            <label class="form-check-label" for="preOrder"> Pre Order </label>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="radio" name="availability" value="Back Order" id="backOrder" {{ request('availability') == 'Back Order' ? 'checked' : '' }}>
                            <label class="form-check-label" for="backOrder"> Back Order </label>
                        </div>
                        <div class="d-grid gap-2 mt-3">
                            <button type="submit" class="btn btn-orange btn-sm">Apply Filter</button>
                            <a href="{{ route('manga') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                        </div>
                    </form>
                </div>
                <a href="{{ route('store') }}" class="btn btn-outline-secondary btn-sm" style="margin-top:15px;">Back to store</a>
            </div>
            {{-- Hasil Manga --}}
            <div class="col-md-9">
                <h4 class="mb-4">Hasil Accessories {{ $availabilityFilter ? "($availabilityFilter)" : '' }}</h4>
                <div class="row">
                    @forelse ($paginatedManga as $manga)
                        <div class="col-6 col-md-4 mb-4">
                            <div class="card h-100">
                                <img src="{{ $manga['image'] }}" class="card-img-top" alt="{{ $manga['title'] }}">
                                <div class="card-body">
                                    <span class="badge bg-success mb-2">{{ $manga['status'] }}</span>
                                    <h6 class="card-title">{{ $manga['title'] }}</h6>
                                    <p>
                                        <span class="price-old">IDR {{ number_format($manga['original_price']) }}</span><br>
                                        <strong class="text-danger">IDR {{ number_format($manga['discount_price']) }}</strong>
                                    </p>
                                    <form action="{{ route('manga.buy') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin akan membeli manga ini?')">
                                        @csrf
                                        <input type="hidden" name="user_name" value="{{ auth()->user()->name }}">
                                        <input type="hidden" name="email" value="{{ auth()->user()->email }}">
                                        <input type="hidden" name="manga_title" value="{{ $manga['title'] }}">
                                        <input type="hidden" name="price" value="{{ $manga['discount_price'] }}">
                                        <button type="submit" class="btn btn-orange btn-sm w-100">Beli Sekarang</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @empty
                        <p>Tidak ada manga tersedia untuk filter ini.</p>
                        @endforelse
                    </div>
                    <div class="d-flex justify-content-center mt-4">
                        @if ($paginatedManga->onFirstPage())
                            <button class="btn btn-pagination disabled">Previous</button>
                        @else
                            <a href="{{ $paginatedManga->previousPageUrl() }}" class="btn btn-pagination">Previous</a>
                        @endif
                        @foreach ($paginatedManga->getUrlRange(1, $paginatedManga->lastPage()) as $page => $url)
                            @if ($page == $paginatedManga->currentPage())
                                <button class="btn btn-pagination active" style="background-color: #ff6600; color: white; padding: 5px 10px; border-radius: 5px;">{{ $page }}</button>
                            @else
                                <a href="{{ $url }}" class="btn btn-pagination">{{ $page }}</a>
                            @endif
                        @endforeach
                        @if ($paginatedManga->hasMorePages())
                            <a href="{{ $paginatedManga->nextPageUrl() }}" class="btn btn-pagination">Next</a>
                        @else
                            <button class="btn btn-pagination disabled">Next</button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </body>
    </html>