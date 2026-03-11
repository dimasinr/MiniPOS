@extends('layouts.app')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h2 style="margin: 0;">Transaksi Saya</h2>
        <a href="{{ route('customer.transactions.create') }}" class="btn btn-primary">Buat Transaksi Baru</a>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Total Quantity</th>
                <th>Total Transaksi</th>
                <th>Tanggal Transaksi</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transactions as $index => $transaction)
            <tr>
                <td>{{ ($transactions->currentPage() - 1) * $transactions->perPage() + $index + 1 }}</td>
                <td>{{ $transaction->total_quantity }}</td>
                <td>Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</td>
                <td>{{ \Carbon\Carbon::parse($transaction->transaction_date)->format('d-m-Y') }}</td>
                <td>
                    <a href="{{ route('customer.transactions.show', $transaction->id) }}" class="btn btn-outline" style="font-size: 0.75rem;">Lihat Transaksi</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="custom-pagination-wrapper">
        <x-custom-pagination :paginator="$transactions" />
    </div>
</div>
@endsection
