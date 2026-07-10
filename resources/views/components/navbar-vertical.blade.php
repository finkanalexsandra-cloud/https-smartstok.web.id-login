@php
    $lowStockItems = \App\Models\Item::whereColumn('stok', '<=', 'min_stok')->get();
@endphp
<header>
    <nav class="navbar navbar-expand navbar-light navbar-top">
        <div class="container-fluid">
            <a href="#" class="burger-btn d-block">
                <i class="bi bi-justify fs-3"></i>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="mt-2 pt-1 ms-3">
                <h4>
                    {{ config('app.name') }}
                </h4>
            </div>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-lg-0">
                    <li class="nav-item dropdown me-3">
                        <a class="nav-link active dropdown-toggle text-gray-600 position-relative" href="#"
                            data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false">
                            <i class="bi bi-bell-fill fs-4 text-gray-600"></i>
                            @if ($lowStockItems->count() > 0)
                                <span
                                    class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                                    style="font-size: 0.65rem;">
                                    {{ $lowStockItems->count() }}
                                </span>
                            @endif
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow-lg" aria-labelledby="dropdownMenuButton"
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
                                                    class="text-danger fw-bold">{{ $item->stok }}</span>
                                                {{ $item->satuan }}
                                                (Min: {{ $item->min_stok }})
                                            </p>
                                        </div>
                                    </a>
                                </li>
                            @empty
                                <li><span class="dropdown-item text-muted text-center py-3">Stok aman, tidak ada
                                        notifikasi</span></li>
                            @endforelse
                        </ul>
                    </li>
                </ul>
                <div class="dropdown">
                    <a href="#" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="user-menu d-flex">
                            <div class="user-name text-end me-3">
                                <h6 class="mb-0 text-gray-600">{{ Auth::user()->name }}</h6>
                                <p class="mb-0 text-sm text-gray-600 text-capitalize">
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
                            <div class="user-img d-flex align-items-center">
                                <div class="avatar avatar-md">
                                    <img src="/img/profile/{{ Auth::user()->foto }}">
                                </div>
                            </div>
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton"
                        style="min-width: 11rem;">
                        <li>
                            <a class="dropdown-item" href="/profile/show"><i class="icon-mid bi bi-person me-2"></i> My
                                Account</a>
                        </li>
                        <hr class="dropdown-divider">
                        </li>
                        <li>
                            <a class="dropdown-item" href="#" data-bs-toggle="modal"
                                data-bs-target="#modal-logout"><i class="icon-mid bi bi-box-arrow-left me-2"></i>
                                Logout</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>
</header>
