@extends('layouts.app-vertical')

@section('page-title')
  <x-page-title-vertical :title="'Pengaturan Sistem'" :btnBack="false" :redirect="'/setting'"></x-page-title-vertical>
@endsection

@section('content')
  <div class="row">
    <div class="col-md-6 col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Upload Logo Sistem</h4>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-center mb-4">
                    <img src="{{ asset('img/logo/logo.png') }}?v={{ time() }}" alt="Current Logo" class="img-thumbnail" style="max-height: 150px; background-color: #f8f9fa;">
                </div>
                
                <form action="{{ route('setting.uploadLogo') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="logo" class="form-label">Pilih File Logo (JPG, PNG, SVG)</label>
                        <input class="form-control @error('logo') is-invalid @enderror" type="file" id="logo" name="logo" required>
                        @error('logo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted d-block mt-2">Sebaiknya gunakan logo berformat PNG transparan (Max: 2MB).</small>
                    </div>
                    
                    <button type="submit" class="btn btn-primary d-block w-100">
                        <i class="bi bi-cloud-arrow-up"></i> Upload Perubahan Logo
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title">Pengaturan Email Notifikasi</h4>
                <div>
                   <a href="{{ route('setting.emailLogs') }}" class="btn btn-sm btn-outline-secondary">Riwayat Log</a>
                   <form action="{{ route('setting.triggerEmail') }}" method="POST" class="d-inline">
                       @csrf
                       <button type="submit" class="btn btn-sm btn-warning" onclick="return confirm('Sistem akan mengecek barang menipis dan mengirimkan email sekarang?')">
                           Cek & Trigger
                       </button>
                   </form>
                   <form action="{{ route('setting.testEmail') }}" method="POST" class="d-inline">
                       @csrf
                       <button type="submit" class="btn btn-sm btn-info text-white">
                           Test SMTP
                       </button>
                   </form>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('setting.saveEmail') }}" method="POST">
                    @csrf
                    <div class="form-group mb-3">
                        <label>Email Penerima Peringatan Stok</label>
                        <input type="email" name="email_recipient" class="form-control" value="{{ $settings['email_recipient'] ?? '' }}" required>
                    </div>
                    <div class="row">
                        <div class="col-md-8 form-group mb-3">
                            <label>SMTP Host</label>
                            <input type="text" name="mail_host" class="form-control" value="{{ $settings['mail_host'] ?? env('MAIL_HOST', 'smtp.gmail.com') }}" required>
                        </div>
                        <div class="col-md-4 form-group mb-3">
                            <label>SMTP Port</label>
                            <input type="number" name="mail_port" class="form-control" value="{{ $settings['mail_port'] ?? env('MAIL_PORT', 587) }}" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group mb-3">
                            <label>SMTP Username (Email)</label>
                            <input type="text" name="mail_username" class="form-control" value="{{ $settings['mail_username'] ?? env('MAIL_USERNAME') }}" required>
                        </div>
                        <div class="col-md-6 form-group mb-3">
                            <label>SMTP Password / App Password</label>
                            <input type="password" name="mail_password" class="form-control" value="{{ $settings['mail_password'] ?? env('MAIL_PASSWORD') }}" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 form-group mb-3">
                            <label>Encryption</label>
                            <select name="mail_encryption" class="form-control">
                                <option value="tls" {{ ($settings['mail_encryption'] ?? env('MAIL_ENCRYPTION')) == 'tls' ? 'selected' : '' }}>TLS</option>
                                <option value="ssl" {{ ($settings['mail_encryption'] ?? env('MAIL_ENCRYPTION')) == 'ssl' ? 'selected' : '' }}>SSL</option>
                                <option value="" {{ ($settings['mail_encryption'] ?? env('MAIL_ENCRYPTION')) == '' ? 'selected' : '' }}>None</option>
                            </select>
                        </div>
                        <div class="col-md-4 form-group mb-3">
                            <label>From Address</label>
                            <input type="email" name="mail_from_address" class="form-control" value="{{ $settings['mail_from_address'] ?? env('MAIL_FROM_ADDRESS') }}" required>
                        </div>
                        <div class="col-md-4 form-group mb-3">
                            <label>From Name</label>
                            <input type="text" name="mail_from_name" class="form-control" value="{{ $settings['mail_from_name'] ?? env('MAIL_FROM_NAME', config('app.name')) }}" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary d-block w-100">
                        <i class="bi bi-save"></i> Simpan Pengaturan Email
                    </button>
                </form>
            </div>
        </div>
    </div>
  </div>
@endsection
