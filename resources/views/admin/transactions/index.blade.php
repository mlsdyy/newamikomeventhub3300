@extends('layouts.admin')
@section('title', 'Manajemen Transaksi')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0">Daftar Transaksi Masuk</h3>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Order ID</th>
                            <th>Nama Pembeli</th>
                            <th>Total Pembayaran</th>
                            <th>Status</th>
                            <th>Tanggal Transaksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $trx)
                            <tr>
                                <td class="fw-bold text-secondary">{{ $trx->order_id }}</td>
                                <td>
                                    <div class="fw-bold">{{ $trx->user->name }}</div>
                                    <span class="text-muted small">{{ $trx->user->email }}</span>
                                </td>
                                <td class="fw-bold">Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge px-3 py-2 rounded-pill {{ $trx->status == 'paid' ? 'bg-success' : ($trx->status == 'pending' ? 'bg-warning text-dark' : 'bg-danger') }}">
                                        {{ strtoupper($trx->status) }}
                                    </span>
                                </td>
                                <td class="text-muted small">
                                    {{ \Carbon\Carbon::parse($trx->created_at)->format('d M Y • H:i') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-5">
                                    <i class="bi bi-receipt fs-1 d-block mb-2"></i>
                                    Belum ada transaksi yang masuk dari user.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $transactions->links() }}
            </div>
        </div>
    </div>
</div>
@endsection