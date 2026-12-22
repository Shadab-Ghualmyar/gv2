@extends('layouts.master')
@section('title',__('Stock adjustment'))
@section('heading',__('Record damaged or missing stock'))
@section('content')
<div class="card"><div class="card-body"><form method="POST" action="{{ route('stock-adjustments.store') }}">@csrf
<div class="row g-3"><div class="col-md-6"><label class="form-label">{{ __('Product *') }}</label><select name="product_id" class="form-select" required><option value="">{{ __('Choose product') }}</option>@foreach($products as $p)<option value="{{ $p->id }}">{{ $p->name }} — available {{ number_format($p->stock,3) }} base units</option>@endforeach</select></div>
<div class="col-md-6"><label class="form-label">{{ __('Reason *') }}</label><select name="adjustment_type" class="form-select" required><option value="lost">{{ __('Lost') }}</option><option value="stolen">{{ __('Stolen') }}</option><option value="broken">{{ __('Broken') }}</option><option value="damaged">{{ __('Damaged') }}</option></select></div>
<div class="col-md-6"><label class="form-label">{{ __('Quantity (selling unit) *') }}</label><input name="quantity" type="number" step="0.001" min="0.001" class="form-control" required></div>
<div class="col-12"><label class="form-label">{{ __('Notes') }}</label><textarea name="notes" class="form-control"></textarea></div></div>
<button class="btn btn-primary mt-3">{{ __('Save adjustment') }}</button> <a href="{{ route('products.index') }}" class="btn btn-light mt-3">{{ __('Cancel') }}</a></form></div></div>
@endsection
