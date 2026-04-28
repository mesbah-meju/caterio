@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h1 class="h3 mb-1">Edit Delivery Assignment</h1>
    <p class="text-muted mb-0">Reassign driver or vehicle before delivery is completed.</p>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        @include('deliveries._form', ['delivery' => $delivery, 'drivers' => $drivers, 'action' => route('deliveries.update', $delivery), 'method' => 'PUT', 'buttonLabel' => 'Update Delivery'])
    </div>
</div>
@endsection