@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h1 class="h3 mb-1">Edit Payment</h1>
    <p class="text-muted mb-0">Adjust payment details. Invoice balances will refresh automatically.</p>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        @include('payments._form', ['payment' => $payment, 'invoice' => $payment->invoice, 'action' => route('payments.update', $payment), 'method' => 'PUT', 'buttonLabel' => 'Update Payment'])
    </div>
</div>
@endsection