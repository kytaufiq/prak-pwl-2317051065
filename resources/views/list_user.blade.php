@extends('layouts.app')

@section('content')
<div class="card shadow-lg">
    <div class="card-header bg-success text-white">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0">
                    <i class="fas fa-users me-2"></i>Daftar Pengguna
                </h4>
                <p class="mb-0 mt-1 opacity-75 small">Kelola data pengguna sistem</p>
            </div>
            <a href="/user/create" class="btn btn-light btn-sm shadow-sm">
                <i class="fas fa-plus-circle me-1"></i> Tambah User Baru
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        @if($users->isEmpty())
            <div class="p-5 text-center">
                <div class="mb-3">
                    <i class="fas fa-users-slash fa-4x text-muted opacity-50"></i>
                </div>
                <div class="alert alert-warning d-inline-block shadow-sm">
                    <i class="fas fa-info-circle me-2"></i>
                    Belum ada data pengguna. Silakan tambahkan pengguna baru.
                </div>
            </div>
        @else
            @include('components.user_table', ['users' => $users])
            
            <div class="p-4 bg-light border-top">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="text-muted">
                        <i class="fas fa-database me-2"></i>
                        Total: <strong>{{ $users->count() }}</strong> pengguna
                    </span>
                    <span class="text-muted small">
                        <i class="fas fa-clock me-1"></i>
                        Diperbarui: {{ now()->format('d M Y, H:i') }}
                    </span>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection