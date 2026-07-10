@extends('layouts.app-vertical')

@section('page-title')
  <x-page-title-vertical :title="'Laporan Stok Barang'" :btnBack="false" :redirect="'/report/stock'"></x-page-title-vertical>
@endsection

@section('content')
  <div class="card">
    <div class="card-header justify-content-between">
        <a href="{{ route('report.stock.print') }}" target="_blank" class="btn btn-icon icon-left btn-danger btn-sm float-end">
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
                    <th>Part Name</th>
                    <th>Name Part</th>
                    <th>Brand</th>
                    <th>Sisa Stok</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($items as $item)
                  <tr>
                      <td>{{ $loop->iteration }}</td>
                      <td>{{ $item->kode }}</td>
                      <td>{{ $item->name_part }}</td>
                      <td>{{ $item->brand ?? '-' }}</td>
                      <td>{{ $item->stok }} {{ $item->satuan }}</td>
                      <td>
                          @if($item->stok <= $item->min_stok)
                              <span class="badge bg-danger">Menipis (< {{ $item->min_stok }})</span>
                          @else
                              <span class="badge bg-success">Aman</span>
                          @endif
                      </td>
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
