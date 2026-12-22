@extends('layouts.master') @section('title', __('New sale')) @section('heading', __('New sale / POS')) @section('content')<form
    method="POST" action="{{ isset($sale) && $sale ? route('sales.update', $sale) : route('sales.store') }}">
    @csrf @if (isset($sale) && $sale)
        @method('PUT')
    @endif
    <div class="card mb-3">
        <div class="card-body row g-3">
            <div class="col-md-4"><label class="form-label">{{ __('Customer') }}</label><select name="customer_id"
                    class="form-select">
                    <option value="">{{ __('Walk-in customer') }}</option>
                    @foreach ($customers as $c)
                        <option value="{{ $c->id }}" @selected(isset($sale) && $sale && $sale->customer_id == $c->id)>{{ $c->name }}</option>
                    @endforeach
                </select></div>
            <div class="col-md-4"><label class="form-label">{{ __('Sale date') }}</label><input type="date"
                    name="sale_date" class="form-control"
                    value="{{ old('sale_date', $sale?->sale_date?->toDateString() ?? today()->toDateString()) }}"
                    required></div>
            <div class="col-md-4"><label class="form-label">{{ __('Discount (AFN)') }}</label><input type="number"
                    min="0" step="0.01" name="discount" class="form-control"
                    value="{{ old('discount', $sale->discount ?? 0) }}"></div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between mb-3">
                <div>
                    <h5>{{ __('Shopping cart') }}</h5><input type="search" id="saleProductSearch"
                        class="form-control form-control-sm"
                        placeholder="{{ __('Search product by name or barcode') }}">
                </div><button type="button" class="btn btn-sm btn-outline-primary"
                    id="addSaleRow">{{ __('+ Add product') }}</button>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>{{ __('Product') }}</th>
                            <th>{{ __('Available stock') }}</th>
                            <th>{{ __('Unit') }}</th>
                            <th>{{ __('Quantity') }}</th>
                            <th>{{ __('Price') }}</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody class="sale-items"></tbody>
                </table>
            </div>
            <div class="text-end fw-bold mb-3">{{ __('Invoice total') }}: <span id="saleTotal">0.00</span> AFN</div>
            <div class="row g-3">
                <div class="col-md-4"><label class="form-label">{{ __('Paid amount (AFN)') }}</label><input
                        type="number" name="paid" min="0" step="0.01" class="form-control"
                        value="{{ old('paid', $sale->paid ?? 0) }}" {{ isset($sale) && $sale ? 'readonly' : '' }}></div>
                <div class="col-md-8"><label class="form-label">{{ __('Notes') }}</label><input name="notes"
                        value="{{ old('notes', $sale->notes ?? '') }}" class="form-control"></div>
            </div>
            <div class="mt-3"><button class="btn btn-success">{{ __('Complete sale') }}</button> <a
                    class="btn btn-light" data-modal-cancel="1" href="{{ route('sales.index') }}">{{ __('Cancel') }}</a></div>
        </div>
    </div>
</form>
@push('scripts')
    <script>
        const products =
            {{ Illuminate\Support\Js::from($products->map(fn($p) => ['id' => $p->id, 'name' => $p->name, 'sku' => $p->sku, 'unit' => $p->selling_unit, 'stock' => $p->stock, 'factor' => $p->selling_unit_factor, 'price' => $p->selling_price, 'purchaseUnit' => $p->purchase_unit, 'purchaseFactor' => $p->purchase_unit_factor, 'purchasePrice' => $p->purchase_unit_selling_price])) }};
            console.log(products)
        let saleRow = 0;
        function addSaleRow() {
            let filtered = products.filter(p => (p.name + ' ' + (p.sku || '')).toLowerCase().includes(($(
                '#saleProductSearch').val() || '').toLowerCase()));
            let opts = filtered.map(p => `<option value="${p.id}">${p.name} (${p.unit})</option>`).join('');
            $('.sale-items').append(
                `<tr><td><select required name="items[${saleRow}][product_id]" class="form-select sale-product"><option value="">{{ __('Choose product') }}</option>${opts}</select></td><td class="stock text-muted">-</td><td><select name="items[${saleRow}][unit_type]" class="form-select sale-unit"><option value="selling">{{ __('Unit') }}</option><option value="purchase">{{ __('Purchase unit') }}</option></select></td><td><input type="number" step="0.001" min="0.001" name="items[${saleRow}][quantity]" class="form-control" value="1" required></td><td class="price">-</td><td><button type="button" class="btn btn-sm btn-outline-danger remove">×</button></td></tr>`
                );
            saleRow++
        }
        $('#addSaleRow').on('click', addSaleRow);
        $('#saleProductSearch').on('input', function() {
            $('.sale-product').each(function() {
                let selected = this.value;
                let f = products.filter(p => (p.name + ' ' + (p.sku || '')).toLowerCase().includes($(
                    '#saleProductSearch').val().toLowerCase()));
                this.innerHTML = '<option value="">{{ __('Choose product') }}</option>' + f.map(p =>
                    `<option value="${p.id}">${p.name} (${p.unit})</option>`).join('');
                this.value = selected;
            });
        });

        function calcSale() {
            let sum = 0;
            $('.sale-items tr').each(function() {
                let p = products.find(x => x.id == $(this).find('.sale-product').val());
                if (p) {
                    let purchase = $(this).find('.sale-unit').val() === 'purchase';
                    let price = purchase ? p.purchasePrice : p.price;
                    let qty = parseFloat($(this).find('input[name*=quantity]').val()) || 0;
                    sum += qty * price;
                }
            });
            let discount = parseFloat($('input[name=discount]').val()) || 0;
            sum = Math.max(0, sum - discount);
            $('#saleTotal').text(sum.toFixed(2));
            if (!{{ isset($sale) && $sale ? 'true' : 'false' }}) $('input[name=paid]').val(sum.toFixed(2));
        }
        $(document).on('change', '.sale-product', function() {
            let p = products.find(x => x.id == this.value),
                tr = $(this).closest('tr');
            tr.find('.stock').text(p ? `${p.stock} base units` : '-');
            tr.find('.sale-unit option[value=selling]').text(p ? p.unit : 'Unit');
            tr.find('.sale-unit option[value=purchase]').text(p ? p.purchaseUnit : 'Purchase unit');
            tr.find('.price').text(p ? `${p.price} AFN / ${p.unit}` : '-');
            calcSale()
        });
        $(document).on('change', '.sale-unit', function() {
            let p = products.find(x => x.id == $(this).closest('tr').find('.sale-product').val());
            if (p) {
                let purchase = this.value === 'purchase';
                $(this).closest('tr').find('.price').text((purchase ? p.purchasePrice : p.price) + ' AFN / ' + (
                    purchase ? p.purchaseUnit : p.unit));
                calcSale()
            }
        });
        $(document).on('click', '.remove', function() {
            $(this).closest('tr').remove();
            calcSale()
        });
        $(document).on('input change', '.sale-items input,.sale-product,.sale-unit,input[name=discount]', calcSale);
        @if (isset($sale) && $sale)
            const existingSaleItems =
                {{ Illuminate\Support\Js::from($sale->details->map(fn($d) => ['product_id' => $d->product_id, 'quantity' => $d->quantity, 'unit_type' => $d->unit === $d->product->purchase_unit ? 'purchase' : 'selling'])) }};
            existingSaleItems.forEach(item => {
                addSaleRow();
                let tr = $('.sale-items tr').last();
                tr.find('.sale-product').val(item.product_id);
                tr.find('.sale-unit').val(item.unit_type);
                tr.find('input[name*=quantity]').val(item.quantity);
                tr.find('.sale-product').trigger('change');
                tr.find('.sale-unit').trigger('change');
            });
            $('input[name=paid]').val('{{ $sale->paid }}');
        @else
            addSaleRow();
        @endif
        calcSale();
    </script>
    @endpush @endsection
