@extends('layouts.app-vertical')

@section('page-title')
  <x-page-title-vertical :title="'Transaksi Stok Keluar'" :btnBack="false" :redirect="'/item'"></x-page-title-vertical>
@endsection

@section('content')
  <div class="card">
    <div class="card-body">
      <form action="{{ route('transaction.storeOut') }}" method="POST">
        @csrf
        
        <div class="row">
          <div class="col-md-6 mb-3">
            <label for="item_id" class="form-label">Pilih Barang <span class="text-danger">*</span></label>
            <select class="form-select @error('item_id') is-invalid @enderror" id="item_id" name="item_id" required>
              <option value="">-- Pilih Barang --</option>
              @foreach($items as $item)
                <option value="{{ $item->id }}" {{ old('item_id') == $item->id ? 'selected' : '' }}>
                  {{ $item->kode }} - {{ $item->name_part }} (Stok: {{ $item->stok }} {{ $item->satuan }})
                </option>
              @endforeach
            </select>
            @error('item_id')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          
          <div class="col-md-6 mb-3">
            <label for="tgl" class="form-label">Tanggal Keluar <span class="text-danger">*</span></label>
            <input type="date" class="form-control @error('tgl') is-invalid @enderror" id="tgl" name="tgl" value="{{ old('tgl', date('Y-m-d')) }}" required>
            @error('tgl')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          
          <div class="col-md-6 mb-3">
            <label for="no_wrs" class="form-label">Nomor Surat Jalan (NO WRS)</label>
            <input type="text" class="form-control @error('no_wrs') is-invalid @enderror" id="no_wrs" name="no_wrs" value="{{ old('no_wrs') }}">
            @error('no_wrs')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          
          <div class="col-md-6 mb-3">
            <label for="qty" class="form-label">Jumlah Barang Keluar (QTY) <span class="text-danger">*</span></label>
            <input type="number" min="1" class="form-control @error('qty') is-invalid @enderror" id="qty" name="qty" value="{{ old('qty', 1) }}" required>
            @error('qty')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="col-md-6 mb-3">
            <label for="dept" class="form-label">Departemen (DEPT)</label>
            <input type="text" class="form-control @error('dept') is-invalid @enderror" id="dept" name="dept" placeholder="Contoh: PLANT" value="{{ old('dept') }}">
            @error('dept')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="col-md-6 mb-3">
            <label for="keterangan" class="form-label">Keterangan / Tujuan</label>
            <input type="text" class="form-control @error('keterangan') is-invalid @enderror" id="keterangan" name="keterangan" value="{{ old('keterangan') }}" placeholder="Contoh: Digunakan untuk proyek A">
            @error('keterangan')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>

        <div class="d-flex justify-content-end mt-4">
          <button type="submit" class="btn btn-warning"><i class="bi bi-save"></i> Simpan Transaksi Keluar</button>
        </div>
      </form>
    </div>
  </div>
@endsection
