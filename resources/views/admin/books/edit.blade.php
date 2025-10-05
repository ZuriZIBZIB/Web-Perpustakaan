@extends('layouts.admin')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-warning text-dark">
                <h4 class="mb-0">✏️ Edit Buku</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.books.update', $book->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Input Judul -->
                    <div class="mb-3">
                        <label for="judul" class="form-label">Judul Buku <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control @error('judul') is-invalid @enderror" 
                               id="judul" 
                               name="judul" 
                               value="{{ old('judul', $book->judul) }}"
                               placeholder="Masukkan judul buku">
                        @error('judul')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Input Penulis -->
                    <div class="mb-3">
                        <label for="penulis" class="form-label">Penulis <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control @error('penulis') is-invalid @enderror" 
                               id="penulis" 
                               name="penulis" 
                               value="{{ old('penulis', $book->penulis) }}"
                               placeholder="Masukkan nama penulis">
                        @error('penulis')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Input Tahun Terbit -->
                    <div class="mb-3">
                        <label for="tahun_terbit" class="form-label">Tahun Terbit <span class="text-danger">*</span></label>
                        <input type="number" 
                               class="form-control @error('tahun_terbit') is-invalid @enderror" 
                               id="tahun_terbit" 
                               name="tahun_terbit" 
                               value="{{ old('tahun_terbit', $book->tahun_terbit) }}"
                               placeholder="Contoh: 2023"
                               min="1900"
                               max="2099">
                        @error('tahun_terbit')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Input Stok -->
                    <div class="mb-3">
                        <label for="stok" class="form-label">Stok <span class="text-danger">*</span></label>
                        <input type="number" 
                               class="form-control @error('stok') is-invalid @enderror" 
                               id="stok" 
                               name="stok" 
                               value="{{ old('stok', $book->stok) }}"
                               placeholder="Jumlah stok"
                               min="0">
                        @error('stok')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Input Deskripsi -->
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi (Opsional)</label>
                        <textarea class="form-control" 
                                  id="deskripsi" 
                                  name="deskripsi" 
                                  rows="4"
                                  placeholder="Masukkan deskripsi buku (opsional)">{{ old('deskripsi', $book->deskripsi) }}</textarea>
                    </div>

                    <!-- Tombol -->
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.books.index') }}" class="btn btn-secondary">
                            ← Kembali
                        </a>
                        <button type="submit" class="btn btn-warning">
                            💾 Update Buku
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection