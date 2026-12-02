{{-- Navigasi area admin. --}}
<div class="bk-panel p-3 p-lg-4 mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <div class="fw-bold text-uppercase small text-muted letter-spacing">Area Admin</div>
            <div class="small">
                Masuk sebagai <strong>{{ auth()->user()->name }}</strong>
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.scholarships.index') }}"
               class="btn btn-sm btn-outline-primary {{ request()->routeIs('admin.scholarships.index', 'admin.scholarships.edit') ? 'active' : '' }}">
                <i class="bi bi-card-list me-1"></i>Kelola Beasiswa
            </a>
            <a href="{{ route('admin.scholarships.create') }}"
               class="btn btn-sm btn-primary {{ request()->routeIs('admin.scholarships.create') ? 'active' : '' }}">
                <i class="bi bi-plus-lg me-1"></i>Tambah Beasiswa
            </a>
            <a href="{{ route('home') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-box-arrow-up-right me-1"></i>Lihat Situs
            </a>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-box-arrow-right me-1"></i>Keluar
                </button>
            </form>
        </div>
    </div>
</div>
