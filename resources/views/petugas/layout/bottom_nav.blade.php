<!-- Bottom Navigation -->
<nav class="bottom-nav">
    <a href="{{ route('petugas.dashboard') }}" class="nav-item {{ Route::is('petugas.dashboard*') ? 'active' : '' }}"
        style="position: relative;">
        <i class="fa-solid fa-house"></i>
        <span>Beranda</span>
    </a>

    <a href="{{ route('petugas.meteran.index') }}" class="nav-item {{ Route::is('petugas.meteran*') ? 'active' : '' }}"
        style="position: relative;">
        <i class="fa-regular fa-file-lines"></i>
        <span>Meteran</span>
    </a>

    <a href="{{ route('petugas.tagihan.index') }}" class="nav-item {{ Route::is('petugas.tagihan*') ? 'active' : '' }}"
        style="position: relative;">
        <i class="fa-solid fa-file-invoice-dollar"></i>
        <span>Tagihan</span>
    </a>

    <a href="{{ route('petugas.keluhan.index') }}" class="nav-item {{ Route::is('petugas.keluhan*') ? 'active' : '' }}"
        style="position: relative;">
        <i class="fa-regular fa-comments">
            @if ($jumlahKeluhanBaru > 0)
                <span class="badge-notif">{{ $jumlahKeluhanBaru }}</span>
            @endif
        </i>
        <span>Keluhan</span>
    </a>

    <a href="{{ route('petugas.lainnya') }}" class="nav-item {{ Route::is('petugas.lainnya') ? 'active' : '' }}"
        style="position: relative;">
        <i class="fa-solid fa-bars"></i>
        <span>Lainnya</span>
    </a>
</nav>
