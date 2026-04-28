@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h1 class="h3 mb-1">Add Menu Item</h1>
    <p class="text-muted mb-0">Create a new menu catalog item.</p>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        @include('menu-items._form', ['menuItem' => $menuItem, 'action' => route('menu-items.store'), 'method' => 'POST', 'buttonLabel' => 'Save Menu Item'])
    </div>
</div>
@endsection