@extends('layouts.app')

@section('content')
<div class="card">
    <h2 style="margin-top: 0; margin-bottom: 2rem;">Semua Transaksi Customer</h2>

    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Customer</th>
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
                <td>{{ $transaction->user->name }}</td>
                <td>{{ $transaction->total_quantity }}</td>
                <td>Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</td>
                <td>{{ \Carbon\Carbon::parse($transaction->transaction_date)->format('d-m-Y') }}</td>
                <td>
                    <a href="{{ route('admin.transactions.show', $transaction->id) }}" class="btn btn-outline" style="font-size: 0.75rem;">Lihat Transaksi</a>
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
