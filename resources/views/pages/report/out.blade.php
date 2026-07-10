@extends('layouts.app-vertical')

@section('page-title')
  <x-page-title-vertical :title="'Laporan Stok Keluar'" :btnBack="false" :redirect="'/report/out'"></x-page-title-vertical>
@endsection

@section('content')
  <div class="card mb-4">
    <div class="card-body">
      <form action="{{ route('report.out') }}" method="GET" class="row align-items-end">
        <div class="col-md-4">
          <label class="form-label">Tanggal Mulai</label>
          <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
        </div>
        <div class="col-md-4">
          <label class="form-label">Tanggal Akhir</label>
          <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
        </div>
        <div class="col-md-4 mt-3 mt-md-0">
          <button type="submit" class="btn btn-primary"><i class="bi bi-filter"></i> Filter</button>
          <a href="{{ route('report.out') }}" class="btn btn-secondary"><i class="bi bi-arrow-counterclockwise"></i> Reset</a>
        </div>
      </form>
    </div>
  </div>

  <div class="card">
    <div class="card-header justify-content-between">
        <a href="{{ route('report.out.print', request()->all()) }}" target="_blank" class="btn btn-icon icon-left btn-danger btn-sm float-end">
          <i class="bi bi-file-earmark-pdf-fill"></i>
          <span class="ms-1">Export PDF</span>
        </a>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-striped table-hover table-bordered table-sm" id="table1">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Tanggal</th>
                    <th>No WRS</th>
                    <th>Dept</th>
                    <th>Part Name</th>
                    <th>Name Part</th>
                    <th>Brand</th>
                    <th>Jumlah Keluar</th>
                    <th>Petugas</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($transactions as $idx => $trx)
                  <tr>
                      <td>{{ $loop->iteration }}</td>
                      <td>{{ \Carbon\Carbon::parse($trx->tgl)->format('d-m-Y') }}</td>
                      <td>{{ $trx->no_wrs ?? '-' }}</td>
                      <td>{{ $trx->dept ?? '-' }}</td>
                      <td>{{ $trx->item->kode ?? '-' }}</td>
                      <td>{{ $trx->item->name_part ?? 'Barang Terhapus' }}</td>
                      <td>{{ $trx->item->brand ?? '-' }}</td>
                      <td>{{ $trx->qty }} {{ $trx->item->satuan ?? '' }}</td>
                      <td>{{ $trx->user->name ?? '-' }}</td>
                      <td>{{ $trx->keterangan }}</td>
                  </tr>
                @endforeach
            </tbody>
        </table>
      </div>
    </div>
  </div>
@endsection

@push('css')
  <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">
@endpush

@push('js')
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>

  <script>
    $(document).ready(function(){
      $('#table1').DataTable({
        ordering: false,
      });
    });
  </script>
@endpush
