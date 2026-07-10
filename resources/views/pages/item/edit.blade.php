@extends('layouts.app-vertical')

@section('page-title')
  <x-page-title-vertical :title="'Edit Barang'" :btnBack="true" :redirect="'/item'"></x-page-title-vertical>
@endsection

@section('content')
  <div class="card">
    <div class="card-body">
      <form action="{{ route('item.update', $item) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="row">
          <div class="col-md-4 mb-3">
            <label for="kode" class="form-label">Part Name (Kode) <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('kode') is-invalid @enderror" id="kode" name="kode" value="{{ old('kode', $item->kode) }}" required>
            @error('kode')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          
          <div class="col-md-4 mb-3">
            <label for="name_part" class="form-label">Name Part <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('name_part') is-invalid @enderror" id="name_part" name="name_part" value="{{ old('name_part', $item->name_part) }}" required>
            @error('name_part')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          
          <div class="col-md-4 mb-3">
            <label for="brand" class="form-label">Brand <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('brand') is-invalid @enderror" id="brand" name="brand" value="{{ old('brand', $item->brand) }}" required>
            @error('brand')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          
          <div class="col-md-4 mb-3">
            <label for="stok" class="form-label">Stok <span class="text-danger">*</span></label>
            <input type="number" class="form-control @error('stok') is-invalid @enderror" id="stok" name="stok" value="{{ old('stok', $item->stok) }}" required>
            @error('stok')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="col-md-4 mb-3">
            <label for="min_stok" class="form-label">Minimal Stok <span class="text-danger">*</span></label>
            <input type="number" class="form-control @error('min_stok') is-invalid @enderror" id="min_stok" name="min_stok" value="{{ old('min_stok', $item->min_stok) }}" required>
            @error('min_stok')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          
          <div class="col-md-4 mb-3">
            <label for="satuan" class="form-label">Satuan (SAT) <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('satuan') is-invalid @enderror" id="satuan" name="satuan" value="{{ old('satuan', $item->satuan) }}" required>
            @error('satuan')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>

        <div class="d-flex justify-content-end mt-4">
          <a href="{{ route('item.index') }}" class="btn btn-secondary me-2">Batal</a>
          <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
@endsection
