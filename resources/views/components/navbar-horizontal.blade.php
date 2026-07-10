@php
    $lowStockItems = \App\Models\Item::whereColumn('stok', '<=', 'min_stok')->get();
@endphp
<div class="header-top">
    <div class="container">
        <div class="logo">
            <a href="index.html"><img src="/img/logo/logo.png" alt="Logo"></a>
        </div>
        <div class="header-top-right d-flex align-items-center">

            <!-- Notification Dropdown -->
            <div class="dropdown me-4">
                <a href="#" id="topbarNotificationDropdown" class="text-gray-600 position-relative"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-bell-fill fs-4 text-gray-600"></i>
                    @if ($lowStockItems->count() > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                            style="font-size: 0.65rem;">
                            {{ $lowStockItems->count() }}
                        </span>
                    @endif
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow-lg" aria-labelledby="topbarNotificationDropdown"
                    style="min-width: 320px;">
                    <li>
                        <h6 class="dropdown-header">Notifikasi Stok Menipis</h6>
                    </li>
                    @forelse($lowStockItems as $item)
                        <li>
                            <a class="dropdown-item d-flex align-items-center py-2" href="/item">
                                <div class="me-3">
                                    <div class="bg-light-warning text-warning rounded-circle d-flex align-items-center justify-content-center"
                                        style="width: 40px; height: 40px;">
                                        <i class="fas fa-exclamation-triangle fs-5"></i>
                                    </div>
                                </div>
                                <div>
                                    <h6 class="mb-0 text-sm fw-bold">{{ $item->name_part }}</h6>
                                    <p class="mb-0 text-xs text-muted">Sisa: <span
                                            class="text-danger fw-bold">{{ $item->stok }}</span> {{ $item->satuan }}
                                        (Min: {{ $item->min_stok }})</p>
                                </div>
                            </a>
                        </li>
                    @empty
                        <li><span class="dropdown-item text-muted text-center py-3">Stok aman, tidak ada
                                notifikasi</span></li>
                    @endforelse
                </ul>
            </div>

            <div class="dropdown">
                <a href="#" id="topbarUserDropdown"
                    class="user-dropdown d-flex align-items-center dropend dropdown-toggle " data-bs-toggle="dropdown"
                    aria-expanded="false">
                    <div class="avatar avatar-md2">
                        <img src="/img/profile/{{ Auth::user()->foto }}" alt="Avatar">
                    </div>
                    <div class="text">
                        <h6 class="user-dropdown-name">{{ Auth::user()->name }}</h6>
                        <p class="user-dropdown-status text-sm text-muted text-capitalize">
                            @if (Auth::user()->role == 'admin')
                                Admin
                            @elseif (Auth::user()->role == 'supervisor')
                                Manajer
                            @elseif (Auth::user()->role == 'warehouse')
                                Pegawai
                            @else
                                {{ ucfirst(Auth::user()->role) }}
                            @endif
                        </p>
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow-lg" aria-labelledby="topbarUserDropdown">
                    <li><a class="dropdown-item" href="/profile/show">My Account</a></li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li><a class="dropdown-item" href="#" data-bs-toggle="modal"
                            data-bs-target="#modal-logout">Logout</a></li>
                </ul>
            </div>

            <!-- Burger button responsive -->
            <a href="#" class="burger-btn d-block d-xl-none">
                <i class="bi bi-justify fs-3"></i>
            </a>
        </div>
    </div>
</div>
