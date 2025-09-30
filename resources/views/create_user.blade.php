@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-lg">
            <div class="card-header bg-primary text-white">
                <div class="d-flex align-items-center">
                    <i class="fas fa-user-plus fa-2x me-3"></i>
                    <div>
                        <h4 class="mb-0">Buat Pengguna Baru</h4>
                        <p class="mb-0 mt-1 opacity-75 small">Lengkapi formulir di bawah ini</p>
                    </div>
                </div>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('user.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label for="nama" class="form-label">
                            <i class="fas fa-user text-primary me-1"></i> Nama Lengkap
                        </label>
                        <input type="text" 
                               id="nama" 
                               name="nama" 
                               class="form-control" 
                               placeholder="Masukkan nama lengkap"
                               required>
                        <div class="form-text">
                            <i class="fas fa-info-circle me-1"></i>
                            Gunakan nama lengkap sesuai identitas
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="npm" class="form-label">
                            <i class="fas fa-id-card text-success me-1"></i> NPM
                        </label>
                        <input type="text" 
                               id="npm" 
                               name="npm" 
                               class="form-control" 
                               placeholder="Contoh: 2317051065"
                               required>
                        <div class="form-text">
                            <i class="fas fa-info-circle me-1"></i>
                            Nomor Pokok Mahasiswa (10 digit)
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="kelas_id" class="form-label">
                            <i class="fas fa-school text-info me-1"></i> Kelas
                        </label>
                        <select name="kelas_id" 
                                id="kelas_id" 
                                class="form-select" 
                                required>
                            <option value="" disabled selected>-- Pilih Kelas --</option>
                            @foreach ($kelas as $kelasItem)
                                <option value="{{ $kelasItem->id }}">
                                    {{ $kelasItem->nama_kelas }}
                                </option>
                            @endforeach
                        </select>
                        <div class="form-text">
                            <i class="fas fa-info-circle me-1"></i>
                            Pilih kelas yang sesuai
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="d-flex gap-2 justify-content-end">
                        <a href="/user" class="btn btn-secondary">
                            <i class="fas fa-times-circle me-1"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save me-1"></i> Simpan Data
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Info Card -->
        <div class="card shadow-sm mt-4 border-0 bg-light">
            <div class="card-body">
                <div class="d-flex align-items-start">
                    <i class="fas fa-lightbulb fa-2x text-warning me-3"></i>
                    <div>
                        <h6 class="fw-bold mb-2">Tips Pengisian</h6>
                        <ul class="mb-0 small text-muted">
                            <li>Pastikan semua data terisi dengan benar</li>
                            <li>NPM harus berupa angka dan sesuai format</li>
                            <li>Pilih kelas yang aktif saat ini</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection