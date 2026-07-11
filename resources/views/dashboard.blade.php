@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 bg-white p-3 rounded shadow-sm border-start border-primary border-4">
    <div>
        <h3 class="fw-bold m-0">Ringkasan Grafik Buku Harian</h3>
        <p class="text-muted m-0 small">Menampilkan data pengeluaran dan pemasukan khusus hari ini</p>
    </div>
    <span class="badge bg-primary p-2 fs-6 shadow-sm">{{ \Carbon\Carbon::today()->translatedFormat('d F Y') }}</span>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card bg-success text-white border-0 shadow-sm rounded-3">
            <div class="card-body p-4">
                <h6 class="card-title text-white-50 uppercase fw-bold small">Total Pemasukan (Today)</h6>
                <h2 class="m-0 fw-bold">Rp {{ number_format($totalPemasukanToday, 0, ',', '.') }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-danger text-white border-0 shadow-sm rounded-3">
            <div class="card-body p-4">
                <h6 class="card-title text-white-50 uppercase fw-bold small">Total Pengeluaran (Today)</h6>
                <h2 class="m-0 fw-bold">Rp {{ number_format($totalPengeluaranToday, 0, ',', '.') }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card {{ $saldoToday >= 0 ? 'bg-info text-white' : 'bg-warning text-dark' }} border-0 shadow-sm rounded-3">
            <div class="card-body p-4">
                <h6 class="card-title opacity-75 uppercase fw-bold small">Sisa Saldo Bersih (Today)</h6>
                <h2 class="m-0 fw-bold">Rp {{ number_format($saldoToday, 0, ',', '.') }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0 rounded-3">
    <div class="card-header bg-white py-3 fw-bold border-bottom text-secondary">
        📋 Log Aktivitas Keuangan Masuk & Keluar Hari Ini
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle m-0">
                <thead class="table-light text-secondary">
                    <tr>
                        <th class="ps-4 py-3">Nama Deskripsi Transaksi</th>
                        <th class="py-3">Kategori Tipe</th>
                        <th class="text-end pe-4 py-3">Jumlah Nominal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactionsToday as $trx)
                    <tr>
                        <td class="ps-4 fw-bold text-dark">{{ $trx->description }}</td>
                        <td>
                            <span class="badge bg-{{ $trx->type == 'pemasukan' ? 'success' : 'danger' }} px-3 py-2">
                                {{ strtoupper($trx->type) }}
                            </span>
                        </td>
                        <td class="text-end pe-4 fw-bold text-{{ $trx->type == 'pemasukan' ? 'success' : 'danger' }} fs-5">
                            {{ $trx->type == 'pemasukan' ? '+' : '-' }} Rp {{ number_format($trx->amount, 0, ',', '.') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted py-5">
                            <span class="fs-1 d-block mb-2">☕</span>
                            Belum ada perputaran dana yang dicatat untuk hari ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection