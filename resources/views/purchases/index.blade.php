@extends('layouts.master') @section('title', __('Purchases')) @section('heading', __('Purchases')) @section('page-actions')<a
    class="btn btn-primary" data-ajax-modal="1" href="{{ route('purchases.create') }}">
    {{ __('+ New purchase') }}</a>@endsection @section('content')<form method="GET" class="mb-3 d-flex gap-2"><input
        name="q" value="{{ request('q') }}" class="form-control"
        placeholder="{{ __('Search invoice or supplier...') }}"><button
        class="btn btn-outline-primary">{{ __('Search') }}</button></form>
<div class="card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>{{ __('Invoice') }}</th>
                    <th>{{ __('Supplier') }}</th>
                    <th>{{ __('Date') }}</th>
                    <th>{{ __('Total') }}</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($purchases as $p)
                    <tr>
                        <td>{{ $p->invoice_no ?: 'PUR-' . $p->id }}</td>
                        <td>{{ $p->supplier->name ?? '-' }}</td>
                        <td>{{ $p->purchase_date->format('Y-m-d') }}</td>
                        <td>{{ number_format($p->total, 2) }} AFN</td>
                        <td><a class="btn btn-sm btn-outline-primary" data-ajax-modal="1"
                                href="{{ route('purchases.show', $p) }}">{{ __('Details') }}</a> <a
                                class="btn btn-sm btn-outline-secondary" data-ajax-modal="1"
                                href="{{ route('purchases.edit', $p) }}">{{ __('Edit') }}</a></td>
                </tr>@empty<tr>
                        <td colspan="5" class="text-center">{{ __('No purchases.') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-3">{{ $purchases->links() }}</div>
</div>@endsection
