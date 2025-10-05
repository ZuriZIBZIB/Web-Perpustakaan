@extends('layouts.admin')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="page-title mb-0">Tambah Buku Baru</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.books.index') }}">Buku</a></li>
                        <li class="breadcrumb-item active">Tambah Baru</li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="card shadow">
            <div class="card-body p-4">
                <form action="{{ route('admin.books.store') }}" method="POST">
                    @csrf

                    <div class="row">
                        <!-- Input Judul -->
                        <div class="col-md-8 mb-3">
                            <label for="judul" class="form-label">
                                Judul Buku <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-white">
                                    <i class="fas fa-book text-primary"></i>
                                </span>
                                <input type="text" 
                                       class="form-control @error('judul') is-invalid @enderror" 
                                       id="judul" 
                                       name="judul" 
                                       value="{{ old('judul') }}"
                                       placeholder="Masukkan judul buku">
                            </div>
                            @error('judul')
                                <div class="text-danger mt-1">
                                    <small><i class="fas fa-exclamation-circle"></i> {{ $message }}</small>
                                </div>
                            @enderror
                        </div>

                        <!-- Input Penulis -->
                        <div class="col-md-4 mb-3">
                            <label for="penulis" class="form-label">
                                Penulis <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-white">
                                    <i class="fas fa-user text-primary"></i>
                                </span>
                                <input type="text" 
                                       class="form-control @error('penulis') is-invalid @enderror" 
                                       id="penulis" 
                                       name="penulis" 
                                       value="{{ old('penulis') }}"
                                       placeholder="Nama penulis">
                            </div>
                            @error('penulis')
                                <div class="text-danger mt-1">
                                    <small><i class="fas fa-exclamation-circle"></i> {{ $message }}</small>
                                </div>
                            @enderror
                        </div>

                        <!-- Input Tahun Terbit -->
                        <div class="col-md-6 mb-3">
                            <label for="tahun_terbit" class="form-label">
                                Tahun Terbit <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-white">
                                    <i class="fas fa-calendar text-primary"></i>
                                </span>
                                <input type="number" 
                                       class="form-control @error('tahun_terbit') is-invalid @enderror" 
                                       id="tahun_terbit" 
                                       name="tahun_terbit" 
                                       value="{{ old('tahun_terbit', date('Y')) }}"
                                       placeholder="Contoh: 2023"
                                       min="1900"
                                       max="{{ date('Y') + 1 }}">
                            </div>
                            @error('tahun_terbit')
                                <div class="text-danger mt-1">
                                    <small><i class="fas fa-exclamation-circle"></i> {{ $message }}</small>
                                </div>
                            @enderror
                        </div>

                        <!-- Input Stok -->
                        <div class="col-md-6 mb-3">
                            <label for="stok" class="form-label">
                                Stok <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-white">
                                    <i class="fas fa-layer-group text-primary"></i>
                                </span>
                                <input type="number" 
                                       class="form-control @error('stok') is-invalid @enderror" 
                                       id="stok" 
                                       name="stok" 
                                       value="{{ old('stok', 1) }}"
                                       placeholder="Jumlah stok"
                                       min="0">
                            </div>
                            @error('stok')
                                <div class="text-danger mt-1">
                                    <small><i class="fas fa-exclamation-circle"></i> {{ $message }}</small>
                                </div>
                            @enderror
                        </div>

                        <!-- Input Deskripsi -->
                        <div class="col-12 mb-4">
                            <label for="deskripsi" class="form-label">
                                Deskripsi <small class="text-muted">(opsional)</small>
                            </label>
                            <textarea class="form-control" 
                                      id="deskripsi" 
                                      name="deskripsi" 
                                      rows="4"
                                      style="resize: none;"
                                      placeholder="Tambahkan deskripsi atau sinopsis buku">{{ old('deskripsi') }}</textarea>
                            <div class="form-text">
                                <i class="fas fa-info-circle"></i>
                                Deskripsi akan membantu pembaca memahami isi buku
                            </div>
                        </div>
                    </div>

                    <!-- Tombol -->
                    <div class="d-flex justify-content-between align-items-center border-top pt-3">
                        <a href="{{ route('admin.books.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i> Simpan Buku
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tips Card -->
        <div class="card bg-light border-0 shadow-sm mt-4">
            <div class="card-body">
                <h5 class="card-title">
                    <i class="fas fa-lightbulb text-warning me-2"></i>
                    Tips Pengisian
                </h5>
                <ul class="card-text ps-4 mb-0">
                    <li>Pastikan judul buku diisi dengan benar dan lengkap</li>
                    <li>Gunakan nama lengkap penulis</li>
                    <li>Tahun terbit tidak boleh melebihi tahun sekarang</li>
                    <li>Stok minimal adalah 0 (nol)</li>
                    <li>Deskripsi bisa diisi dengan sinopsis atau informasi tambahan tentang buku</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection