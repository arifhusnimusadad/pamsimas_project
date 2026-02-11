<!-- Bottom Navigation -->
<nav class="bottom-nav">
    <a href="{{ route('pelanggan.home') }}" class="nav-item {{ Route::is('pelanggan.home') ? 'active' : '' }}">
        <i class="fa-solid fa-house"></i>
        <span>Beranda</span>
    </a>

    <a href="{{ route('pelanggan.tagihan.index') }}"
        class="nav-item {{ Route::is('pelanggan.tagihan.*') ? 'active' : '' }}" style="position: relative;">
        <i class="fa-regular fa-file-lines" style="position: relative;">
            @if ($jumlahTagihanBaru > 0)
                <span class="badge-notif-red">{{ $jumlahTagihanBaru }}</span>
            @endif
        </i>
        <span>Tagihan</span>
    </a>

    <a href="{{ route('keluhan.index') }}" class="nav-item {{ Route::is('keluhan.*') ? 'active' : '' }}"
        style="position: relative;">
        <i class="fa-regular fa-comments" style="position: relative;">
            @if ($jumlahKeluhanSaya > 0)
                <span class="badge-notif">{{ $jumlahKeluhanSaya }}</span>
            @endif
        </i>
        <span>Keluhan</span>
    </a>
    <a href="{{ route('pelanggan.lainnya') }}" class="nav-item {{ Route::is('pelanggan.lainnya') ? 'active' : '' }}">
        <i class="fa-solid fa-bars"></i>
        <span>Lainnya</span>
    </a>
</nav>
