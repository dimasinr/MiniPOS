@extends('layouts.app')

@section('content')
<div class="card" style="max-width: 900px; margin: 0 auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h2 style="margin: 0;">Buat Transaksi</h2>
        <a href="{{ route('customer.transactions.index') }}" class="btn btn-outline">Batal</a>
    </div>

    @if($errors->has('error'))
        <div class="alert alert-danger">
            {{ $errors->first('error') }}
        </div>
    @endif

    <form action="{{ route('customer.transactions.store') }}" method="POST">
        @csrf
        <div style="display: flex; gap: 2rem; align-items: flex-start;">
            <!-- Left Side: Products -->
            <div style="flex: 1;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 1.5rem; font-weight: 600; color: var(--text-muted); padding: 0 1rem;">
                    <span>Produk</span>
                    <span style="margin-right: 2rem;">Kuantitas</span>
                </div>
                
                @foreach($products as $product)
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem; padding: 0 1rem;">
                    <div style="font-weight: 500;">
                        {{ $product->name }} - Rp {{ number_format($product->price, 0, ',', '.') }}
                    </div>
                    <div style="width: 120px;">
                        <input type="number" name="products[{{ $product->id }}]" 
                               class="form-control qty-input" 
                               data-price="{{ $product->price }}" 
                               value="0" min="0" 
                               style="text-align: right; padding-right: 1rem;">
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Vertical Divider -->
            <div style="width: 1px; background: var(--border); align-self: stretch; margin: 1rem 0;"></div>

            <!-- Right Side: Summary -->
            <div style="width: 300px; padding-top: 2rem;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 1.5rem;">
                    <span style="font-weight: 500; color: var(--text-muted);">Total Kuantitas:</span>
                    <span id="grand-total-qty" style="font-weight: 700; font-size: 1.25rem;">0</span>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span style="font-weight: 500; color: var(--text-muted);">Total Transaksi:</span>
                    <span style="font-weight: 700; font-size: 1.25rem; color: var(--primary);">Rp <span id="grand-total-price">0</span></span>
                </div>
            </div>
        </div>

        <div style="margin-top: 3rem; border-top: 1px solid var(--border); padding-top: 2rem;">
            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem; font-size: 1.125rem; background: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe; font-weight: 600;">
                Buat Transaksi
            </button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const qtyInputs = document.querySelectorAll('.qty-input');
        const grandTotalQtyEl = document.getElementById('grand-total-qty');
        const grandTotalPriceEl = document.getElementById('grand-total-price');

        function formatNumber(num) {
            return new Intl.NumberFormat('id-ID').format(num);
        }

        function calculate() {
            let totalQty = 0;
            let totalPrice = 0;

            qtyInputs.forEach(input => {
                const qty = parseInt(input.value) || 0;
                const price = parseFloat(input.dataset.price);
                const subtotal = qty * price;
                
                totalQty += qty;
                totalPrice += subtotal;
            });

            grandTotalQtyEl.textContent = totalQty;
            grandTotalPriceEl.textContent = formatNumber(totalPrice);
        }

        qtyInputs.forEach(input => {
            input.addEventListener('input', calculate);
            input.addEventListener('change', calculate);
        });

        calculate();
    });
</script>
@endsection
