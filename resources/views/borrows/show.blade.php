@extends('layouts.master')
@section('title',__('Borrow details'))
@section('heading',__('Borrow details'))
@section('content')
@php($paid=(float)$borrow->payments->sum('amount'))
@php($due=max(0,(float)$borrow->total-$paid))
<div class="card mb-3"><div class="card-body">
<div class="row g-3">
<div class="col-md-3"><span class="text-muted">{{ __('Customer') }}</span><div class="fw-bold">{{ $borrow->customer->name }}</div></div>
<div class="col-md-3"><span class="text-muted">{{ __('Borrow date') }}</span><div>{{ $borrow->borrow_date->format('Y-m-d') }}</div></div>
<div class="col-md-3"><span class="text-muted">{{ __('Due date') }}</span><div>{{ $borrow->due_date?->format('Y-m-d') ?? '-' }}</div></div>
<div class="col-md-3"><span class="text-muted">{{ __('Status') }}</span><div><span class="badge {{ $due<=0?'bg-success':($paid>0?'bg-info text-dark':'bg-warning text-dark') }}">{{ $due<=0?__('Paid Customer'):($paid>0?__('Partially paid'):__('Has outstanding debt')) }}</span></div></div>
</div>
<hr><div class="row text-center"><div class="col-md-4"><div class="text-muted">{{ __('Total borrowed amount') }}</div><h5>{{ number_format($borrow->total,2) }} AFN</h5></div><div class="col-md-4"><div class="text-muted">{{ __('Total paid') }}</div><h5 class="text-success">{{ number_format($paid,2) }} AFN</h5></div><div class="col-md-4"><div class="text-muted">{{ __('Outstanding debt') }}</div><h5 class="{{ $due>0?'text-danger':'text-success' }}">{{ number_format($due,2) }} AFN</h5></div></div>
</div></div>
<div class="card mb-3"><div class="card-body"><h5>{{ __('Borrowed items') }}</h5><div class="table-responsive"><table class="table"><thead><tr><th>{{ __('Product') }}</th><th>{{ __('Quantity') }}</th><th>{{ __('Unit price') }}</th><th>{{ __('Subtotal') }}</th><th>{{ __('Returned') }}</th><th>{{ __('Return remaining') }}</th><th>{{ __('Return product') }}</th></tr></thead><tbody>
@foreach($borrow->details as $d)
@php($remainingQuantity=max(0,(float)$d->quantity-(float)$d->returned_quantity))
<tr>
<td>{{ $d->product->name }}</td>
<td>{{ $d->quantity }} {{ $d->unit }}</td>
<td>{{ number_format($d->unit_price,2) }} AFN</td>
<td>{{ number_format($d->quantity*$d->unit_price,2) }} AFN</td>
<td>{{ number_format($d->returned_quantity,3) }} {{ $d->unit }}</td>
<td>{{ number_format($remainingQuantity,3) }} {{ $d->unit }}</td>
<td>
@if($remainingQuantity>0)
<form method="POST" action="{{ route('borrows.returns',[$borrow,$d]) }}" class="d-flex gap-1">@csrf
<input type="number" name="quantity" class="form-control form-control-sm" style="max-width:110px" min="0.001" max="{{ number_format($remainingQuantity,3,'.','') }}" step="0.001" placeholder="{{ __('Qty') }}" required>
<button class="btn btn-sm btn-outline-success">{{ __('Return') }}</button>
</form>
@else <span class="badge bg-success">{{ __('Fully returned') }}</span> @endif
</td>
</tr>
@endforeach
</tbody></table></div></div></div>
<div class="card mb-3"><div class="card-body"><h5>{{ __('Receive repayment') }}</h5>
@if($due>0)
<form method="POST" action="{{ route('borrows.payments',$borrow) }}" class="row g-3">@csrf
<div class="col-md-4"><label class="form-label">{{ __('Amount received (AFN)') }} *</label><input type="number" name="amount" class="form-control" min="0.01" max="{{ number_format($due,2,'.','') }}" step="0.01" required></div>
<div class="col-md-4"><label class="form-label">{{ __('Payment date') }} *</label><input type="date" name="payment_date" class="form-control" value="{{ today()->toDateString() }}" required></div>
<div class="col-md-4"><label class="form-label">{{ __('Notes') }}</label><input name="notes" class="form-control"></div>
<div class="col-12"><button class="btn btn-success">{{ __('Receive payment') }}</button></div>
</form>
@else <div class="alert alert-success mb-0">{{ __('This borrow has been fully paid. The customer is marked as Paid Customer.') }}</div>@endif
</div></div>
<div class="card"><div class="card-body"><h5>{{ __('Payment history') }}</h5><div class="table-responsive"><table class="table mb-0"><thead><tr><th>{{ __('Date') }}</th><th>{{ __('Amount') }}</th><th>{{ __('Notes') }}</th></tr></thead><tbody>
@forelse($borrow->payments as $payment)<tr><td>{{ $payment->payment_date->format('Y-m-d') }}</td><td>{{ number_format($payment->amount,2) }} AFN</td><td>{{ $payment->notes ?: '-' }}</td></tr>@empty<tr><td colspan="3" class="text-center">{{ __('No payment history.') }}</td></tr>@endforelse
</tbody></table></div></div></div>
@endsection
