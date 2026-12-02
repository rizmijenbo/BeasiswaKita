@extends('layouts.app')

@php
    $isEdit = $scholarship->exists;
    $requirements = old('requirements_akademik_text', $requirementText['akademik'] ?? '');
    $requirementsAdministrasi = old('requirements_administrasi_text', $requirementText['administrasi'] ?? '');
    $requirementsUmum = old('requirements_umum_text', $requirementText['umum'] ?? '');
    $requirementValues = [
        'akademik' => $requirements,
        'administrasi' => $requirementsAdministrasi,
        'umum' => $requirementsUmum,
    ];
@endphp

@section('title', $isEdit ? 'Ubah Beasiswa' : 'Tambah Beasiswa')
@section('meta_description', 'Form pengelolaan data beasiswa BeasiswaKita.')

@section('content')
    <section class="bk-page-header py-4">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-2 small">
                    <li class="breadcrumb-item"><a href="{{ route('admin.scholarships.index') }}">Kelola Beasiswa</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $isEdit ? 'Ubah' : 'Tambah' }}</li>
                </ol>
            </nav>
            <h1 class="h3 fw-bold mb-1">{{ $isEdit ? 'Ubah Beasiswa' : 'Tambah Beasiswa Baru' }}</h1>
            <p class="mb-0">
                {{ $isEdit ? 'Perbarui informasi beasiswa yang sudah ada.' : 'Lengkapi data beasiswa terbaru agar tampil di katalog.' }}
            </p>
        </div>
    </section>

    <div class="container mt-4">
        @include('admin.partials.nav')

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i>Periksa kembali isian berikut:</div>
                <ul class="mb-0 small">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST"
              action="{{ $isEdit ? route('admin.scholarships.update', $scholarship) : route('admin.scholarships.store') }}">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            {{-- ============ INFORMASI UTAMA ============ --}}
            <div class="bk-panel p-4 mb-4">
                <h2 class="h5 fw-bold mb-3"><i class="bi bi-info-circle text-primary me-2"></i>Informasi Beasiswa</h2>

                <div class="row g-3">
                    <div class="col-lg-8">
                        <label for="name" class="form-label small fw-semibold">Nama beasiswa <span class="text-danger">*</span></label>
                        <input type="text" id="name" name="name" value="{{ old('name', $scholarship->name) }}"
                               class="form-control @error('name') is-invalid @enderror" maxlength="255" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        @if ($isEdit)
                            <div class="form-text">URL: /beasiswa/{{ $scholarship->slug }} (tetap, tidak berubah saat nama diubah)</div>
                        @endif
                    </div>

                    <div class="col-lg-4">
                        <label for="level" class="form-label small fw-semibold">Jenjang <span class="text-danger">*</span></label>
                        <select id="level" name="level" class="form-select @error('level') is-invalid @enderror" required>
                            @foreach (\App\Models\Scholarship::LEVELS as $level)
                                <option value="{{ $level }}" @selected(old('level', $scholarship->level) === $level)>
                                    {{ $level }}
                                </option>
                            @endforeach
                        </select>
                        @error('level')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="organizer" class="form-label small fw-semibold">Penyelenggara <span class="text-danger">*</span></label>
                        <input type="text" id="organizer" name="organizer" value="{{ old('organizer', $scholarship->organizer) }}"
                               class="form-control @error('organizer') is-invalid @enderror" maxlength="255" required>
                        @error('organizer')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="summary" class="form-label small fw-semibold">Ringkasan <span class="text-danger">*</span></label>
                        <input type="text" id="summary" name="summary" value="{{ old('summary', $scholarship->summary) }}"
                               class="form-control @error('summary') is-invalid @enderror" maxlength="300" required>
                        @error('summary')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Satu kalimat singkat (maksimal 300 karakter) yang tampil di kartu katalog.</div>
                    </div>

                    <div class="col-12">
                        <label for="description" class="form-label small fw-semibold">Deskripsi lengkap <span class="text-danger">*</span></label>
                        <textarea id="description" name="description" rows="5"
                                  class="form-control @error('description') is-invalid @enderror" maxlength="5000" required>{{ old('description', $scholarship->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="benefits_text" class="form-label small fw-semibold">Cakupan bantuan <span class="text-danger">*</span></label>
                        <textarea id="benefits_text" name="benefits_text" rows="4"
                                  class="form-control @error('benefits') is-invalid @enderror" required>{{ old('benefits_text', implode("\n", $scholarship->benefits ?? [])) }}</textarea>
                        @error('benefits')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Satu poin per baris, mis. "Bantuan biaya pendidikan sesuai ketentuan".</div>
                    </div>
                </div>
            </div>

            {{-- ============ JADWAL & TAUTAN ============ --}}
            <div class="bk-panel p-4 mb-4">
                <h2 class="h5 fw-bold mb-3"><i class="bi bi-calendar3 text-primary me-2"></i>Jadwal &amp; Tautan</h2>

                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="open_date" class="form-label small fw-semibold">Tanggal dibuka <span class="text-danger">*</span></label>
                        <input type="date" id="open_date" name="open_date"
                               value="{{ old('open_date', $scholarship->open_date?->format('Y-m-d')) }}"
                               class="form-control @error('open_date') is-invalid @enderror" required>
                        @error('open_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="deadline" class="form-label small fw-semibold">Tenggat pendaftaran <span class="text-danger">*</span></label>
                        <input type="date" id="deadline" name="deadline"
                               value="{{ old('deadline', $scholarship->deadline?->format('Y-m-d')) }}"
                               class="form-control @error('deadline') is-invalid @enderror" required>
                        @error('deadline')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="official_url" class="form-label small fw-semibold">Situs resmi <span class="text-danger">*</span></label>
                        <input type="url" id="official_url" name="official_url"
                               value="{{ old('official_url', $scholarship->official_url) }}"
                               class="form-control @error('official_url') is-invalid @enderror"
                               placeholder="https://" maxlength="2048" required>
                        @error('official_url')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1"
                                   @checked(old('is_active', $scholarship->is_active))>
                            <label class="form-check-label" for="is_active">
                                <span class="fw-semibold">Tayangkan di situs</span>
                                <span class="d-block small text-muted">Jika dimatikan, beasiswa tidak muncul di katalog, kalender, dan beranda.</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ============ PERSYARATAN ============ --}}
            <div class="bk-panel p-4 mb-4">
                <h2 class="h5 fw-bold mb-1"><i class="bi bi-list-check text-primary me-2"></i>Persyaratan</h2>
                <p class="small text-muted">Satu syarat per baris. Bagian yang dikosongkan tidak ditampilkan di halaman detail.</p>

                <div class="row g-3">
                    @foreach (\App\Models\Requirement::CATEGORIES as $key => $meta)
                        <div class="col-lg-4">
                            <label for="requirements_{{ $key }}_text" class="form-label small fw-semibold">
                                <i class="bi bi-{{ $meta['icon'] }} me-1"></i>{{ $meta['label'] }}
                            </label>
                            <textarea id="requirements_{{ $key }}_text" name="requirements_{{ $key }}_text" rows="5"
                                      class="form-control">{{ $requirementValues[$key] ?? '' }}</textarea>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- ============ DOKUMEN WAJIB ============ --}}
            <div class="bk-panel p-4 mb-4">
                <h2 class="h5 fw-bold mb-1"><i class="bi bi-file-earmark-check text-primary me-2"></i>Dokumen Wajib</h2>
                <p class="small text-muted">Pilih dokumen yang perlu disiapkan pendaftar (terhubung ke halaman Panduan Dokumen).</p>

                @error('document_guides')
                    <div class="text-danger small mb-2">{{ $message }}</div>
                @enderror

                <div class="row g-2">
                    @foreach ($guides as $guide)
                        <div class="col-sm-6 col-lg-4">
                            <div class="form-check p-3 border rounded-3 h-100">
                                <input class="form-check-input ms-0 me-2" type="checkbox"
                                       id="guide-{{ $guide->id }}" name="document_guides[]" value="{{ $guide->id }}"
                                       @checked(in_array($guide->id, old('document_guides', $selectedGuides), true))>
                                <label class="form-check-label small" for="guide-{{ $guide->id }}">
                                    <i class="bi bi-{{ $guide->icon }} text-primary me-1"></i>{{ $guide->title }}
                                </label>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2 justify-content-end mb-4">
                <a href="{{ route('admin.scholarships.index') }}" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Beasiswa' }}
                </button>
            </div>
        </form>
    </div>
@endsection
