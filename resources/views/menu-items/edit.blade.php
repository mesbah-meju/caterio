@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h1 class="h3 mb-1">Edit Menu Item</h1>
    <p class="text-muted mb-0">Update menu item details.</p>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        @include('menu-items._form', ['menuItem' => $menuItem, 'action' => route('menu-items.update', $menuItem), 'method' => 'PUT', 'buttonLabel' => 'Update Menu Item'])
    </div>
</div>
@endsection