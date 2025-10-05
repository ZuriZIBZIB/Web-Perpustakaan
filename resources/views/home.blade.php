@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<div class="bg-primary bg-gradient text-white py-5 mb-4">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="display-4 fw-bold mb-3">Perpustakaan Digital</h1>
                <p class="lead mb-4">Temukan ribuan buku untuk menambah wawasan dan pengetahuan Anda. Baca dan pinjam dengan mudah.</p>
            </div>
            <div class="col-md-6 text-center">
                <img src="https://illustrations.popsy.co/white/work-from-home.svg" 
                     alt="Hero image" 
                     class="img-fluid" 
                     style="max-height: 300px;">
            </div>
        </div>
    </div>
</div>

<div class="container">
    <!-- Search Bar with Filters -->
    <div class="card search-bar mb-4">
        <div class="card-body p-0">
            <form action="{{ route('home') }}" method="GET">
                <div class="row g-0">
                    <div class="col-md-6">
                        <div class="input-group border-end">
                            <span class="input-group-text border-0 bg-white">
                                <i class="fas fa-search text-primary"></i>
                            </span>
                            <input type="text" 
                                   name="search" 
                                   class="form-control border-0 py-3" 
                                   placeholder="Cari judul buku atau penulis..."
                                   value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select name="tahun" class="form-select border-0 py-3 rounded-0">
                            <option value="">Semua Tahun</option>
                            @for($i = date('Y'); $i >= 2000; $i--)
                                <option value="{{ $i }}" {{ request('tahun') == $i ? 'selected' : '' }}>
                                    {{ $i }}
                                </option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100 h-100 rounded-0">
                            <i class="fas fa-search me-2"></i> Cari Buku
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-0 bg-light">
                <div class="card-body text-center">
                    <div class="display-4 text-primary mb-2">
                        <i class="fas fa-books"></i>
                    </div>
                    <h3 class="h5 mb-2">{{ $books->total() }}</h3>
                    <p class="text-muted mb-0">Total Buku</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 bg-light">
                <div class="card-body text-center">
                    <div class="display-4 text-success mb-2">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h3 class="h5 mb-2">{{ $books->where('stok', '>', 0)->count() }}</h3>
                    <p class="text-muted mb-0">Buku Tersedia</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 bg-light">
                <div class="card-body text-center">
                    <div class="display-4 text-info mb-2">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <h3 class="h5 mb-2">{{ $books->where('tahun_terbit', date('Y'))->count() }}</h3>
                    <p class="text-muted mb-0">Buku Terbaru</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Daftar Buku -->
    <h2 class="mb-4">Daftar Buku</h2>
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
        @forelse($books as $book)
        <div class="col">
            <div class="card h-100 book-card">
                <!-- Status Badge -->
                <div class="book-status">
                    @if($book->stok > 0)
                        <span class="badge bg-success">Tersedia</span>
                    @else
                        <span class="badge bg-danger">Tidak Tersedia</span>
                    @endif
                </div>

                <div class="card-body">
                    <h5 class="card-title mb-1">{{ $book->judul }}</h5>
                    <p class="card-subtitle mb-3">
                        <i class="fas fa-user me-1 text-muted"></i>
                        {{ $book->penulis }}
                    </p>
                    
                    <div class="d-flex justify-content-between mb-3">
                        <span class="badge bg-light text-dark">
                            <i class="fas fa-calendar me-1"></i>
                            {{ $book->tahun_terbit }}
                        </span>
                        <span class="badge bg-light text-dark">
                            <i class="fas fa-layer-group me-1"></i>
                            Stok: {{ $book->stok }}
                        </span>
                    </div>

                    @if($book->deskripsi)
                        <p class="card-text small mb-3">
                            {{ Str::limit($book->deskripsi, 100) }}
                        </p>
                    @endif

                    <button class="btn btn-sm btn-outline-primary w-100" 
                            {{ $book->stok == 0 ? 'disabled' : '' }}
                            data-bs-toggle="tooltip"
                            data-bs-title="{{ $book->stok == 0 ? 'Buku tidak tersedia' : 'Pinjam buku ini' }}"
                            onclick="alert('Fitur peminjaman akan segera hadir!')">
                        <i class="fas fa-bookmark me-1"></i>
                        Pinjam Buku
                    </button>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="card border-0 bg-light">
                <div class="card-body text-center py-5">
                    <img src="https://illustrations.popsy.co/gray/falling-books.svg" 
                         alt="No books" 
                         style="max-width: 200px; opacity: 0.5" 
                         class="mb-3">
                    <h3 class="h5 text-muted">Tidak ada buku yang tersedia</h3>
                    <p class="text-muted mb-0">Silakan coba pencarian lain atau kembali lagi nanti.</p>
                </div>
            </div>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="row mt-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <p class="text-muted mb-0">
                Menampilkan {{ $books->firstItem() ?? 0 }} - {{ $books->lastItem() ?? 0 }} 
                dari {{ $books->total() }} buku
            </p>
            <div>
                {{ $books->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
