@extends('layouts.app-vertical')

@section('page-title')
  <x-page-title-vertical :title="'Log Riwayat Email'" :btnBack="true" :redirect="'/setting'"></x-page-title-vertical>
@endsection

@section('content')
  <div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Riwayat Pengiriman Email Notifikasi</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Penerima</th>
                                <th>Pesan</th>
                                <th>Status</th>
                                <th>Keterangan Error</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($logs as $log)
                                <tr>
                                    <td>{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                                    <td>{{ $log->recipient_email }}</td>
                                    <td>{{ $log->message }}</td>
                                    <td>
                                        @if($log->status == 'success')
                                            <span class="badge bg-success">Berhasil</span>
                                        @else
                                            <span class="badge bg-danger">Gagal</span>
                                        @endif
                                    </td>
                                    <td>{{ $log->error_message ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">Belum ada riwayat email.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">
                    {{ $logs->links() }}
                </div>
            </div>
        </div>
    </div>
  </div>
@endsection
