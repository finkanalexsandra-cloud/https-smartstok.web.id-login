@extends('layouts.app-vertical')

@section('page-title')
  <x-page-title-vertical :title="'Detail Barang'" :btnBack="true" :redirect="'/item'"></x-page-title-vertical>
@endsection

@section('content')
  <div class="card">
    <div class="card-body">
      <table class="table table-striped table-bordered">
        <tr>
          <th width="30%">Part Name (Kode)</th>
          <td>{{ $item->kode }}</td>
        </tr>
        <tr>
          <th>Name Part</th>
          <td>{{ $item->name_part }}</td>
        </tr>
        <tr>
          <th>Brand</th>
          <td>{{ $item->brand }}</td>
        </tr>
        <tr>
          <th>Stok Saat Ini</th>
          <td>
            {{ $item->stok }} {{ $item->satuan }}
            @if($item->stok <= $item->min_stok)
              <span class="badge bg-danger ms-2">Stok Menipis</span>
            @else
              <span class="badge bg-success ms-2">Stok Aman</span>
            @endif
          </td>
        </tr>
        <tr>
          <th>Batas Minimum Stok</th>
          <td>{{ $item->min_stok }} {{ $item->satuan }}</td>
        </tr>
        <tr>
          <th>Dibuat Pada</th>
          <td>{{ $item->created_at->format('d M Y H:i:s') }}</td>
        </tr>
        <tr>
          <th>Diperbarui Pada</th>
          <td>{{ $item->updated_at->format('d M Y H:i:s') }}</td>
        </tr>
      </table>
      
      <div class="mt-4">
        <a href="{{ route('item.edit', $item) }}" class="btn btn-warning icon-left me-2">
            <i class="bi bi-pencil"></i> Edit Barang
        </a>
      </div>
    </div>
  </div>
@endsection
