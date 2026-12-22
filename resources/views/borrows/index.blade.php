@extends('layouts.master')
@section('title',__('Borrowed products'))
@section('heading',__('Borrowed products'))
@section('page-actions')<a class="btn btn-primary" data-ajax-modal="1" href="{{ route('borrows.create') }}">{{ __('+ New borrow') }}</a>@endsection
@section('content')
<div class="card"><div class="table-responsive"><table class="table mb-0"><thead><tr>
<th>#</th><th>{{ __('Customer') }}</th><th>{{ __('Borrow date') }}</th><th>{{ __('Due date') }}</th><th>{{ __('Total') }}</th><th>{{ __('Paid amount (AFN)') }}</th><th>{{ __('Outstanding debt') }}</th><th>{{ __('Status') }}</th><th></th>
</tr></thead><tbody>
@forelse($borrows as $b)
@php($paid=(float)$b->payments->sum('amount'))
<tr><td>{{ $b->id }}</td><td>{{ $b->customer->name }}</td><td>{{ $b->borrow_date->format('Y-m-d') }}</td><td>{{ $b->due_date?->format('Y-m-d') ?? '-' }}</td><td>{{ number_format($b->total,2) }} AFN</td><td>{{ number_format($paid,2) }} AFN</td><td>{{ number_format(max(0,$b->total-$paid),2) }} AFN</td>
<td><span class="badge {{ $paid >= $b->total ? 'bg-success' : ($paid>0?'bg-info text-dark':'bg-warning text-dark') }}">{{ $paid >= $b->total ? __('Paid') : ($paid>0?__('Partially paid'):__('Unpaid')) }}</span></td>
<td><a class="btn btn-sm btn-outline-primary" data-ajax-modal="1" href="{{ route('borrows.show',$b) }}">{{ __('Manage payments') }}</a></td></tr>
@empty<tr><td colspan="9" class="text-center">{{ __('No borrow records.') }}</td></tr>@endforelse
</tbody></table></div><div class="p-3">{{ $borrows->links() }}</div></div>
@endsection
