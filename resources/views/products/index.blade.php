@extends('layouts.master') @section('title', __('Products')) @section('heading', __('Products')) @section('page-actions')<a
    class="btn btn-primary" data-ajax-modal="1" href="{{ route('products.create') }}">
{{ __('+ Add product') }}</a>@endsection
@section('content')<div class="card">
    <div class="card-body">
        <form class="row g-2 mb-3">
            <div class="col-md-4"><input name="q" class="form-control" value="{{ request('q') }}"
                    placeholder="{{ __('Search product or SKU') }}"></div>
            <div class="col-auto"><button class="btn btn-outline-primary">{{ __('Search') }}</button></div>
        </form>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('Name') }}</th>
                        <th>{{ __('SKU') }}</th>
                        <th>{{ __('Stock') }}</th>
                        <th>{{ __('Purchase unit') }}</th>
                        <th>{{ __('Selling unit') }}</th>
                        <th>{{ __('Sell price') }}</th>
                        <th>{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $p)
                        <tr>
                            <td>{{ $products->firstItem() + $loop->index }}</td>
                            <td>{{ $p->name }}</td>
                            <td>{{ $p->sku }}</td>
                            <td><span
                                    class="badge {{ $p->stock <= $p->low_stock ? 'bg-danger' : 'bg-success' }}">{{ number_format($p->stock, 3) }}</span>
                            </td>
                            <td>{{ $p->purchase_unit }} ({{ $p->purchase_unit_factor }})</td>
                            <td>{{ $p->selling_unit }} ({{ $p->selling_unit_factor }})</td>
                            <td>{{ number_format($p->selling_price, 2) }} AFN</td>
                            <td class="text-nowrap"><a class="btn btn-sm btn-outline-info" data-ajax-modal="1"
                                    href="{{ route('products.show', $p) }}">{{ __('View') }}</a> <a
                                    class="btn btn-sm btn-outline-primary" data-ajax-modal="1"
                                    href="{{ route('products.edit', $p) }}">{{ __('Edit') }}</a>
                                <form class="d-inline delete-form" method="POST"
                                    action="{{ route('products.destroy', $p) }}">@csrf @method('DELETE')<button
                                        class="btn btn-sm btn-outline-danger">{{ __('Delete') }}</button></form>
                            </td>
                    </tr>@empty<tr>
                            <td colspan="8" class="text-center py-4">{{ __('No records found') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>{{ $products->links() }}
    </div>
</div>@endsection
