<aside class="main-sidebar sidebar-light bg-white elevation-4">
    <!-- Brand Logo -->
    <a href="#" class="brand-link d-flex align-items-center">
        <i class="fas fa-tint text-primary ml-2 mr-2"></i>
        <span class="brand-text font-weight-bold">PAMSIMAS</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- User Panel -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <i class="fas fa-user-circle fa-2x text-secondary"></i>
            </div>
            <div class="info">
                <a href="{{ route('admin.profil') }}" class="d-block">
                    {{ Auth::user()->name }}
                </a>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" role="menu">

                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}"
                        class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <!-- MASTER DATA -->
                <li class="nav-header text-muted">MASTER DATA</li>

                <li class="nav-item">
                    <a href="{{ route('admin.user.index') }}"
                        class="nav-link {{ request()->is('admin/user*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-users-cog"></i>
                        <p>Pengguna</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.pelanggan.index') }}"
                        class="nav-link {{ request()->is('admin/pelanggan*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-users"></i>
                        <p>Pelanggan</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.tarif.index') }}"
                        class="nav-link {{ request()->is('admin/tarif*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-sliders-h"></i>
                        <p>Tarif Meter</p>
                    </a>
                </li>

                <!-- TRANSAKSI -->
                <li class="nav-header text-muted mt-2">TRANSAKSI</li>

                <li class="nav-item">
                    <a href="{{ route('admin.tagihan.index') }}"
                        class="nav-link {{ request()->is('admin/tagihan*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-file-invoice-dollar"></i>
                        <p>Tagihan</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.verifikasi.index') }}"
                        class="nav-link {{ request()->is('admin/verifikasi*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-money-check-alt"></i>
                        <p>
                            Pembayaran
                            @if ($pendingPembayaran > 0)
                                <span class="badge badge-danger right">{{ $pendingPembayaran }}</span>
                            @endif
                        </p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.keluhan') }}"
                        class="nav-link {{ request()->is('admin/keluhan*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-exclamation-circle"></i>
                        <p>Keluhan</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.pemutusan') }}"
                        class="nav-link {{ request()->is('admin/pemutusan*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-faucet"></i>
                        <p>Pemutusan</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.pengingat') }}"
                        class="nav-link {{ request()->is('admin/pengingat*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-bell"></i>
                        <p>Pengingat</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.laporan') }}"
                        class="nav-link {{ request()->is('admin/laporan*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-chart-line"></i>
                        <p>Rekap & Laporan</p>
                    </a>
                </li>

                <!-- Logout -->
                <li class="nav-header text-muted mt-3">LAINNYA</li>
                <li class="nav-item" style="margin-bottom: 3rem">
                    <a href="{{ route('logout') }}" class="nav-link text-danger"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="nav-icon fas fa-sign-out-alt"></i>
                        <p>Logout</p>
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </li>

            </ul>
        </nav>
    </div>
</aside>
