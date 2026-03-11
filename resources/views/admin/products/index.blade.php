@extends('layouts.app')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h2 style="margin: 0;">Daftar Produk</h2>
        <a href="{{ route('products.create') }}" class="btn btn-primary">Tambah Produk</a>
    </div>

    <form action="{{ route('products.index') }}" method="GET" style="display: flex; gap: 1rem; margin-bottom: 2rem; align-items: flex-end;">
        <div class="form-group" style="margin-bottom: 0; flex: 1;">
            <label>Cari Produk</label>
            <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Nama produk...">
        </div>
        <div class="form-group" style="margin-bottom: 0; width: 150px;">
            <label>Min Harga</label>
            <input type="number" name="min_price" class="form-control" value="{{ request('min_price') }}">
        </div>
        <div class="form-group" style="margin-bottom: 0; width: 150px;">
            <label>Max Harga</label>
            <input type="number" name="max_price" class="form-control" value="{{ request('max_price') }}">
        </div>
        <button type="submit" class="btn btn-outline">Filter</button>
        <a href="{{ route('products.index') }}" class="btn btn-outline">Reset</a>
    </form>

    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $index => $product)
            <tr>
                <td>{{ ($products->currentPage() - 1) * $products->perPage() + $index + 1 }}</td>
                <td>{{ $product->name }}</td>
                <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                <td class="actions">
                    <a href="{{ route('products.edit', $product->id) }}" class="btn btn-outline" style="font-size: 0.75rem;">Update</a>
                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" style="font-size: 0.75rem;">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="custom-pagination-wrapper">
        <x-custom-pagination :paginator="$products" />
    </div>
</div>
@endsection
