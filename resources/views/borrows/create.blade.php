@extends('layouts.master') @section('title', __('New borrow')) @section('heading', __('Borrow products')) @section('content')
<form method="POST" action="{{ route('borrows.store') }}">
    @csrf<div class="card mb-3">
        <div class="card-body row g-3">
            <div class="col-md-4"><label class="form-label">{{ __('Customer *') }}</label><select name="customer_id"
                    class="form-select" required>
                    <option value="">{{ __('Choose customer') }}</option>
                    @foreach ($customers as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select></div>
            <div class="col-md-4"><label class="form-label">{{ __('Borrow date *') }}</label><input type="date"
                    name="borrow_date" class="form-control" value="{{ today()->toDateString() }}" required></div>
            <div class="col-md-4"><label class="form-label">{{ __('Expected return date') }}</label><input
                    type="date" name="due_date" class="form-control"></div>
            <div class="col-12"><label class="form-label">{{ __('Notes') }}</label><input name="notes"
                    class="form-control"></div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between mb-3">
                <h5>{{ __('Products') }}</h5><button type="button" class="btn btn-sm btn-outline-primary"
                    id="addBorrowRow">{{ __('+ Add product') }}</button>
            </div>
            <table class="table">
                <thead>
                    <tr>
                        <th>{{ __('Product') }}</th>
                        <th>{{ __('Available stock') }}</th>
                        <th>{{ __('Quantity') }}</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody class="borrow-items"></tbody>
            </table><button class="btn btn-primary">{{ __('Save borrow') }}</button> <a
                href="{{ route('borrows.index') }}" class="btn btn-light" data-modal-cancel="1">{{ __('Cancel') }}</a>
        </div>
    </div>
</form>
@push('scripts')
    <script>
          const products =
            {{ Illuminate\Support\Js::from($products->map(fn($p) => ['id' => $p->id, 'name' => $p->name, 'sku' => $p->sku, 'unit' => $p->selling_unit, 'stock' => $p->stock, 'factor' => $p->selling_unit_factor, 'price' => $p->selling_price, 'purchaseUnit' => $p->purchase_unit, 'purchaseFactor' => $p->purchase_unit_factor, 'purchasePrice' => $p->purchase_unit_selling_price])) }};
        let i = 0;

        function addBorrowRow() {
            let opts = products.map(p => `<option value="${p.id}">${p.name} (${p.unit})</option>`).join('');
            $('.borrow-items').append(
                `<tr><td><select required name="items[${i}][product_id]" class="form-select borrow-product"><option value="">{{ __('Choose') }}</option>${opts}</select></td><td class="stock">-</td><td><input required type="number" step="0.001" min="0.001" name="items[${i}][quantity]" value="1" class="form-control"></td><td><button type="button" class="btn btn-sm btn-outline-danger remove">×</button></td></tr>`
                );
            i++
        }
        $('#addBorrowRow').on('click', addBorrowRow);
        $(document).on('change', '.borrow-product', function() {
            let p = products.find(x => x.id == this.value);
            $(this).closest('tr').find('.stock').text(p ? p.stock + ' base units' : '-')
        });
        $(document).on('click', '.remove', function() {
            $(this).closest('tr').remove()
        });
        addBorrowRow();
    </script>
    @endpush @endsection
