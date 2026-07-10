@extends('layouts.app-vertical')

@section('page-title')
  <x-page-title-vertical :title="'Dashboard'" :btnBack="false"></x-page-title-vertical>
@endsection

@section('content')

<div class="row">
  <div class="col-12 col-lg-9">
    <div class="row">
        <div class="col-6 col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body px-4 py-4-5">
                    <div class="row">
                        <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start ">
                            <div class="stats-icon purple mb-2">
                                <i class="iconly-boldShow"></i>
                            </div>
                        </div>
                        <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                            <h6 class="text-muted font-semibold">Total Barang</h6>
                            <h6 class="font-extrabold mb-0">{{ $totalItems }}</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body px-4 py-4-5">
                    <div class="row">
                        <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start ">
                            <div class="stats-icon blue mb-2">
                                <i class="iconly-boldProfile"></i>
                            </div>
                        </div>
                        <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                            <h6 class="text-muted font-semibold">Total Pengguna</h6>
                            <h6 class="font-extrabold mb-0">{{ $totalUsers }}</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body px-4 py-4-5">
                    <div class="row">
                        <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start ">
                            <div class="stats-icon green mb-2">
                                <i class="iconly-boldAdd-User"></i>
                            </div>
                        </div>
                        <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                            <h6 class="text-muted font-semibold">Stok Masuk</h6>
                            <h6 class="font-extrabold mb-0">{{ $totalStockIn }}</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body px-4 py-4-5">
                    <div class="row">
                        <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start ">
                            <div class="stats-icon red mb-2">
                                <i class="iconly-boldBookmark"></i>
                            </div>
                        </div>
                        <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                            <h6 class="text-muted font-semibold">Stok Keluar</h6>
                            <h6 class="font-extrabold mb-0">{{ $totalStockOut }}</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4>Transaksi Bulanan (Tahun Ini)</h4>
                </div>
                <div class="card-body">
                    <div id="chart-profile-visit"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12 col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h4>Peringatan Stok Menipis</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-lg">
                            <thead>
                                <tr>
                                    <th>Part Name</th>
                                    <th>Name Part</th>
                                    <th>Brand</th>
                                    <th>Stok</th>
                                    <th>Minimal Stok</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($lowStockItems as $item)
                                <tr>
                                    <td><p class="font-bold mb-0">{{ $item->kode }}</p></td>
                                    <td>{{ $item->name_part }}</td>
                                    <td>{{ $item->brand ?? '-' }}</td>
                                    <td><span class="badge bg-danger">{{ $item->stok }} {{ $item->satuan }}</span></td>
                                    <td>{{ $item->min_stok }} {{ $item->satuan }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center">Tidak ada barang dengan stok menipis</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
  </div>
  <div class="col-12 col-lg-3">
    <div class="card">
        <div class="card-header">
            <h4>Ringkasan Transaksi</h4>
        </div>
        <div class="card-body">
            <div id="chart-visitors-profile"></div>
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            <h4>Transaksi Terakhir</h4>
        </div>
        <div class="card-content pb-4">
            @forelse($recentTransactions as $transaction)
            <div class="recent-message d-flex px-4 py-3">
                <div class="avatar avatar-lg d-flex align-items-center justify-content-center">
                    <div class="stats-icon {{ $transaction->type == 'IN' ? 'green' : 'red' }} mb-2 m-0 p-0" style="width: 2.5rem; height: 2.5rem;">
                        <i class="iconly-bold{{ $transaction->type == 'IN' ? 'Arrow---Down' : 'Arrow---Up' }} text-white" style="font-size: 1.2rem;"></i>
                    </div>
                </div>
                <div class="name ms-4">
                    <h5 class="mb-1">{{ $transaction->item->name_part ?? 'Barang Terhapus' }}</h5>
                    <h6 class="text-muted mb-0">{{ $transaction->type == 'IN' ? 'Stok Masuk' : 'Stok Keluar' }} : {{ $transaction->qty }} ({{ \Carbon\Carbon::parse($transaction->tgl)->translatedFormat('d M Y') }})</h6>
                </div>
            </div>
            @empty
            <div class="recent-message d-flex px-4 py-3">
                <div class="name ms-4">
                    <h5 class="mb-1">Tidak ada transaksi terbaru</h5>
                </div>
            </div>
            @endforelse
        </div>
    </div>
  </div>
</div>

@endsection

@push('css')
  <link rel="stylesheet" href="/mazer/assets/compiled/css/iconly.css">
@endpush

@push('js')
<!-- Need: Apexcharts -->
<script src="/mazer/assets/extensions/apexcharts/apexcharts.min.js"></script>
<script>
    var chartData = @json($chartData);
    var totalStockIn = {{ $totalStockIn }};
    var totalStockOut = {{ $totalStockOut }};

    var optionsProfileVisit = {
      annotations: {
        position: "back",
      },
      dataLabels: {
        enabled: false,
      },
      chart: {
        type: "bar",
        height: 300,
      },
      fill: {
        opacity: 1,
      },
      plotOptions: {},
      series: [
        {
          name: "Stok Masuk",
          data: chartData.stock_in,
        },
        {
          name: "Stok Keluar",
          data: chartData.stock_out,
        }
      ],
      colors: ["#435ebe", "#dc3545"],
      xaxis: {
        categories: chartData.months,
      },
    };

    let optionsVisitorsProfile = {
      series: [totalStockIn, totalStockOut],
      labels: ["Stok Masuk", "Stok Keluar"],
      colors: ["#435ebe", "#dc3545"],
      chart: {
        type: "donut",
        width: "100%",
        height: "350px",
      },
      legend: {
        position: "bottom",
      },
      plotOptions: {
        pie: {
          donut: {
            size: "30%",
          },
        },
      },
    };

    var chartProfileVisit = new ApexCharts(
      document.querySelector("#chart-profile-visit"),
      optionsProfileVisit
    );
    var chartVisitorsProfile = new ApexCharts(
      document.getElementById("chart-visitors-profile"),
      optionsVisitorsProfile
    );

    chartProfileVisit.render();
    chartVisitorsProfile.render();
</script>
@endpush
