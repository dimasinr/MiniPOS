@extends('layouts.app')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h2 style="margin: 0;">Detail Transaksi</h2>
        <a href="{{ route('admin.transactions.index') }}" class="btn btn-outline">Kembali</a>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem; padding: 1.5rem; background: var(--bg-body); border-radius: 8px;">
        <div>
            <p style="margin: 0; color: var(--text-muted); font-size: 0.875rem;">Nama Customer</p>
            <p style="margin: 0.25rem 0 0; font-weight: 600;">{{ $transaction->user->name }}</p>
        </div>
        <div>
            <p style="margin: 0; color: var(--text-muted); font-size: 0.875rem;">Tanggal Transaksi</p>
            <p style="margin: 0.25rem 0 0; font-weight: 600;">{{ \Carbon\Carbon::parse($transaction->transaction_date)->format('d-m-Y') }}</p>
        </div>
        <div>
            <p style="margin: 0; color: var(--text-muted); font-size: 0.875rem;">Total Quantity</p>
            <p style="margin: 0.25rem 0 0; font-weight: 600;">{{ $transaction->total_quantity }}</p>
        </div>
        <div>
            <p style="margin: 0; color: var(--text-muted); font-size: 0.875rem;">Total Transaksi</p>
            <p style="margin: 0.25rem 0 0; font-weight: 600; color: var(--primary);">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</p>
        </div>
    </div>

    <h3 style="margin-bottom: 1rem;">Produk yang Dibeli</h3>
    <table class="table">
        <thead>
            <tr>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Quantity</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaction->items as $item)
            <tr>
                <td>{{ $item->product->name }}</td>
                <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                <td>{{ $item->quantity }}</td>
                <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
