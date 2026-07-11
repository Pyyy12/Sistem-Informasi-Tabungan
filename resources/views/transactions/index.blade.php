@extends('layouts.app')

@section('content')
<div class="row">
    <!-- Kolom Form Tambah Data -->
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header bg-dark text-white fw-bold py-3 rounded-top-3">
                🖋️ Formulir Entry Data Baru
            </div>
            <div class="card-body p-4">
                @if(session('success'))
                    <div class="alert alert-success border-0 small py-2 mb-3">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('transactions.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Keterangan / Alasan</label>
                        <input type="text" name="description" class="form-control" placeholder="Contoh: Beli Makan Siang, Gaji Pokok" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nominal Tunai (Rp)</label>
                        <input type="number" name="amount" class="form-control" min="1" placeholder="Masukkan angka saja" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Jenis Klasifikasi</label>
                        <select name="type" class="form-select" required>
                            <option value="pemasukan">Uang Masuk (Pemasukan)</option>
                            <option value="pengeluaran">Uang Keluar (Pengeluaran)</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-bold">Tanggal Transaksi</label>
                        <input type="date" name="transaction_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <button type="submit" class="btn btn-success w-100 fw-bold py-2 shadow-sm">Simpan Catatan Finansial</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Kolom Tabel List Utama -->
    <div class="col-md-8">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header bg-white fw-bold py-3 text-secondary border-bottom">
                📚 Master Ledger Riwayat Pembukuan Tabungan
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle m-0">
                        <thead class="table-light text-secondary">
                            <tr>
                                <th class="ps-3 py-3">Tanggal</th>
                                <th class="py-3">Keterangan</th>
                                <th class="py-3">Tipe</th>
                                <th class="py-3">Besaran Dana</th>
                                <th class="text-center pe-3 py-3">Navigasi Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $trx)
                            <tr>
                                <td class="ps-3 small text-muted">{{ $trx->transaction_date->format('d/m/Y') }}</td>
                                <td class="fw-bold">{{ $trx->description }}</td>
                                <td>
                                    <span class="badge bg-{{ $trx->type == 'pemasukan' ? 'success' : 'danger' }} px-2 py-1.5 rounded">
                                        {{ ucfirst($trx->type) }}
                                    </span>
                                </td>
                                <td class="fw-bold text-{{ $trx->type == 'pemasukan' ? 'success' : 'danger' }}">
                                    Rp {{ number_format($trx->amount, 0, ',', '.') }}
                                </td>
                                <td class="text-center pe-3">
                                    <button type="button" class="btn btn-sm btn-warning fw-semibold px-2" data-bs-toggle="modal" data-bs-target="#editModal{{ $trx->id }}">
                                        Edit
                                    </button>

                                    <form action="{{ route('transactions.destroy', $trx->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah anda yakin menghapus riwayat transaksi ini secara permanen?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger px-2">Hapus</button>
                                    </form>

                                    <!-- Modal Untuk Edit Data -->
                                    <div class="modal fade" id="editModal{{ $trx->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog text-start">
                                            <div class="modal-content border-0 shadow">
                                                <div class="modal-header bg-warning text-dark">
                                                    <h5 class="modal-title fw-bold">⚙️ Edit Log Transaksi</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <form action="{{ route('transactions.update', $trx->id) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-body p-4">
                                                        <div class="mb-3">
                                                            <label class="form-label small fw-bold">Deskripsi Perubahan</label>
                                                            <input type="text" name="description" class="form-control" value="{{ $trx->description }}" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label small fw-bold">Nominal Nominal Baru (Rp)</label>
                                                            <input type="number" name="amount" class="form-control" value="{{ intval($trx->amount) }}" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label small fw-bold">Ubah Tipe Transaksi</label>
                                                            <select name="type" class="form-select" required>
                                                                <option value="pemasukan" {{ $trx->type == 'pemasukan' ? 'selected' : '' }}>Pemasukan</option>
                                                                <option value="pengeluaran" {{ $trx->type == 'pengeluaran' ? 'selected' : '' }}>Pengeluaran</option>
                                                            </select>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label small fw-bold">Sesuaikan Tanggal</label>
                                                            <input type="date" name="transaction_date" class="form-control" value="{{ $trx->transaction_date->format('Y-m-d') }}" required>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer bg-light">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-warning fw-bold">Simpan Seluruh Perubahan</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Modal -->

                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-5">Belum ada riwayat pembukuan kas yang terdata di sistem database.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection