@extends('layouts.app')
<style>
    .table-modern {
        border-collapse: separate;
        border-spacing: 0 10px;
    }

    .table-modern thead th {
        background: #f6f8fb;
        border: none !important;
        font-size: 12px;
        letter-spacing: .5px;
        text-transform: uppercase;
        color: #6c757d;
        padding: 14px 12px;
    }

    .table-modern tbody tr {
        background: #fff;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        transition: .2s ease;
    }

    .table-modern tbody tr:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 22px rgba(0, 0, 0, 0.08);
    }

    .table-modern tbody td {
        border: none !important;
        padding: 14px 12px;
        vertical-align: middle;
    }

    /* Reference badge (QT-00013 style upgrade) */
    .ref-badge {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 8px;
        border: 1px solid #ff5a3c;
        color: #ff5a3c;
        font-weight: 600;
        font-size: 12px;
        background: rgba(255, 90, 60, 0.06);
    }

    /* Status badge */
    .status-badge {
        padding: 5px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 500;
    }

    /* Action buttons (DataTables style) */
    .action-btns {
        display: flex;
        justify-content: flex-end;
        gap: 6px;
    }

    .action-btns .btn {
        width: 30px;
        height: 30px;
        padding: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 5px;
    }

    .action-btns .btn i {
        font-size: 0.8rem !important;
    }
</style>
@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h1 class="h3 mb-1">Subscriptions</h1>
        <p class="text-muted mb-0">Corporate catering subscriptions and daily meal generation.</p>
    </div>
    <div class="d-flex gap-2">
        <form action="{{ route('subscriptions.generate-today') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-success">Generate Today</button>
        </form>
        <a href="{{ route('subscriptions.create') }}" class="btn btn-primary">Add Subscription</a>
    </div>
</div>

<div class="card shadow-sm mb-4 border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-modern align-middle mb-0">
                 <thead>
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Package</th>
                        <th>Billing Cycle</th>
                        <th>Start</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($subscriptions as $subscription)
                    <tr>
                        <td>{{ $subscription->customer?->display_name ?? '-' }}</td>
                        <td>{{ $subscription->package?->name ?? '-' }}</td>
                        <td>{{ ucfirst($subscription->billing_cycle) }}</td>
                        <td>{{ optional($subscription->start_date)->format('M d, Y') }}</td>
                        <td><span class="badge text-bg-{{ $subscription->status === 'active' ? 'success' : ($subscription->status === 'paused' ? 'warning' : 'secondary') }}">{{ ucfirst($subscription->status) }}</span></td>
                        <td class="text-end">
                            <div class="gap-2 action-btns">
                                <a href="{{ route('subscriptions.show', $subscription) }}" class="btn btn-dark">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
                                <a href="{{ route('subscriptions.edit', $subscription) }}" class="btn btn-primary">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                @if ($subscription->status === 'active')
                                <form action="{{ route('subscriptions.pause', $subscription) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-warning">
                                        <i class="bi bi-pause-fill"></i>
                                    </button>
                                </form>
                                @elseif ($subscription->status === 'paused')
                                <form action="{{ route('subscriptions.resume', $subscription) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-success">
                                        <i class="bi bi-play-fill"></i>
                                    </button>
                                </form>
                                @endif
                                <form action="{{ route('subscriptions.destroy', $subscription) }}" method="POST" onsubmit="return confirm('Delete this subscription?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">No subscriptions found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white">{{ $subscriptions->links('pagination::bootstrap-5') }}</div>
    </div>
</div>
@endsection