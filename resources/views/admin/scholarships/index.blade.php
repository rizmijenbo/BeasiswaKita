@extends('layouts.app')

@section('title', 'Kelola Beasiswa')
@section('meta_description', 'Kelola data beasiswa BeasiswaKita.')

@section('content')
    <section class="bk-page-header py-4">
        <div class="container">
            <h1 class="h3 fw-bold mb-1">Kelola Beasiswa</h1>
            <p class="mb-0">Tambahkan beasiswa terbaru, perbarui data, atau hapus yang sudah tidak berlaku.</p>
        </div>
    </section>

    <div class="container mt-4">
        @include('admin.partials.nav')

        <div class="bk-panel shadow-sm overflow-hidden">
            <div class="p-3 p-lg-4 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-3">
                <form action="{{ route('admin.scholarships.index') }}" method="GET" role="search" class="d-flex gap-2">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input type="search" name="q" value="{{ $keyword }}" class="form-control"
                               placeholder="Cari nama atau penyelenggara..." maxlength="100" aria-label="Cari beasiswa">
                    </div>
                    <button type="submit" class="btn btn-outline-primary">Cari</button>
                    @if ($keyword !== '')
                        <a href="{{ route('admin.scholarships.index') }}" class="btn btn-outline-secondary"
                           title="Atur ulang pencarian"><i class="bi bi-x-lg"></i></a>
                    @endif
                </form>

                <span class="small text-muted">
                    {{ $scholarships->total() }} beasiswa
                    @if ($keyword !== '')
                        untuk "{{ $keyword }}"
                    @endif
                </span>
            </div>

            @if ($scholarships->isEmpty())
                <div class="text-center p-5">
                    <i class="bi bi-journal-plus fs-1 text-muted d-block mb-2"></i>
                    <h2 class="h5 fw-bold">Belum ada data</h2>
                    <p class="text-muted">Tambahkan beasiswa terbaru untuk mulai mengisi katalog.</p>
                    <a href="{{ route('admin.scholarships.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-lg me-1"></i>Tambah Beasiswa
                    </a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">Beasiswa</th>
                                <th scope="col">Jenjang</th>
                                <th scope="col">Tenggat</th>
                                <th scope="col">Status</th>
                                <th scope="col" class="text-center">Persyaratan</th>
                                <th scope="col" class="text-center">Tayang</th>
                                <th scope="col" class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($scholarships as $scholarship)
                                <tr>
                                    <td style="min-width: 220px">
                                        <div class="fw-semibold">{{ $scholarship->name }}</div>
                                        <div class="small text-muted">{{ $scholarship->organizer }}</div>
                                    </td>
                                    <td>
                                        <span class="badge bk-level bk-level-{{ strtolower($scholarship->level) }}">
                                            {{ $scholarship->level }}
                                        </span>
                                    </td>
                                    <td class="small text-nowrap">{{ $scholarship->deadline->translatedFormat('d M Y') }}</td>
                                    <td>
                                        <span class="badge rounded-pill {{ $scholarship->badge_class }}">
                                            {{ $scholarship->status_label }}
                                        </span>
                                    </td>
                                    <td class="text-center small">{{ $scholarship->requirements_count }}</td>
                                    <td class="text-center">
                                        @if ($scholarship->is_active)
                                            <i class="bi bi-check-circle-fill text-success" title="Tayang"></i>
                                            <span class="visually-hidden">Tayang</span>
                                        @else
                                            <i class="bi bi-eye-slash text-muted" title="Disembunyikan"></i>
                                            <span class="visually-hidden">Disembunyikan</span>
                                        @endif
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <a href="{{ route('scholarships.show', $scholarship) }}" target="_blank" rel="noopener noreferrer"
                                           class="btn btn-sm btn-outline-secondary" title="Lihat halaman publik">
                                            <i class="bi bi-box-arrow-up-right"></i>
                                        </a>
                                        <a href="{{ route('admin.scholarships.edit', $scholarship) }}"
                                           class="btn btn-sm btn-outline-primary" title="Ubah">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.scholarships.destroy', $scholarship) }}"
                                              class="d-inline"
                                              onsubmit="return confirm('Hapus beasiswa &quot;{{ $scholarship->name }}&quot;? Pengingat email terkait juga akan terhapus.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($scholarships->hasPages())
                    <div class="p-3 border-top">
                        {{ $scholarships->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
@endsection
