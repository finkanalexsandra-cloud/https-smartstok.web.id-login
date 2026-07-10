@extends('layouts.app-vertical')

@section('page-title')
  <x-page-title-vertical :title="'Data Barang'" :btnBack="false" :redirect="'/item'"></x-page-title-vertical>
@endsection

@section('content')
  <div class="card">
    <div class="card-header justify-content-between">
        @if(auth()->user()->isAdmin())
        <a href="{{ route('item.create') }}" class="btn btn-icon icon-left btn-primary btn-sm float-start">
          <i class="bi bi-plus-square"></i>
          <span class="ms-1">Tambah Barang</span>
        </a>
        @endif
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-striped table-hover table-sm" id="table1">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Part Name (Kode)</th>
                    <th>Name Part</th>
                    <th>Brand</th>
                    <th>Stok</th>
                    <th>Satuan (SAT)</th>
                    <th>Min Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($items as $item)
                  <tr>
                      <td>{{ $loop->iteration }}</td>
                      <td>{{ $item->kode }}</td>
                      <td>{{ $item->name_part }}</td>
                      <td>{{ $item->brand }}</td>
                      <td>
                          @if($item->stok <= $item->min_stok)
                              <span class="badge bg-danger">{{ $item->stok }}</span>
                          @else
                              <span class="badge bg-success">{{ $item->stok }}</span>
                          @endif
                      </td>
                      <td>{{ $item->satuan }}</td>
                      <td>{{ $item->min_stok }}</td>
                      <td>
                        <div class="btn-group">
                          <a href="{{ route('item.show', $item) }}" class="btn btn-icon icon-left btn-sm btn-success me-1" >
                            <i class="bi bi-eye"> </i>
                          </a>
                          @if(auth()->user()->isAdmin())
                          <a href="{{ route('item.edit', $item) }}" class="btn btn-icon icon-left btn-sm btn-warning me-1" >
                            <i class="bi bi-pencil"> </i>
                          </a>
                          <button class="btn btn-icon icon-left btn-sm btn-delete btn-danger" data-id="{{ $item->id }}" data-name="{{ $item->name_part }}" data-bs-toggle="modal" data-bs-target="#modal-delete">
                            <i class="bi bi-trash"> </i>
                          </button>
                          @endif
                        </div>
                      </td>
                  </tr>
                @endforeach
            </tbody>
        </table>
      </div>
    </div>
  </div>

  @include('pages.item._delete')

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

      $('.btn-delete').on('click', function(){
        $('#delete-name').html($(this).data('name'));
        $('#form-delete').attr('action', '/item/' + $(this).data('id'));
        $('#modal-delete').modal('show');
      });
    });
  </script>
@endpush
