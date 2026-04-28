<?php

namespace App\Http\Controllers;

use App\Http\Requests\ApproveOrderRequest;
use App\Http\Requests\DeliverOrderRequest;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderRequest;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Package;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(private readonly OrderService $orderService)
    {
    }

    public function index(Request $request): View
    {
        $orders = Order::query()
            ->with(['customer', 'package'])
            ->search($request->string('search')->toString())
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('orders.index', compact('orders'));
    }

    public function create(): View
    {
        return view('orders.create', [
            'order' => new Order(),
            'customers' => Customer::query()->orderBy('contact_person')->get(),
            'packages' => Package::query()->where('status', 'active')->orderBy('name')->get(),
        ]);
    }

    public function store(StoreOrderRequest $request): RedirectResponse
    {
        $order = $this->orderService->createOneTimeOrder($request->validated());

        return redirect()
            ->route('orders.show', $order)
            ->with('status', 'Order created successfully.');
    }

    public function show(Order $order): View
    {
        $order->load(['customer', 'package', 'placedBy']);

        return view('orders.show', compact('order'));
    }

    public function edit(Order $order): View
    {
        return view('orders.edit', [
            'order' => $order,
            'customers' => Customer::query()->orderBy('contact_person')->get(),
            'packages' => Package::query()->where('status', 'active')->orderBy('name')->get(),
        ]);
    }

    public function update(UpdateOrderRequest $request, Order $order): RedirectResponse
    {
        $validated = $request->validated();

        $order->update([
            'customer_id' => $validated['customer_id'],
            'package_id' => $validated['package_id'],
            'quantity' => $validated['quantity'],
            'event_date' => $validated['event_date'],
            'scheduled_for' => $validated['event_date'],
            'notes' => filled($validated['notes'] ?? null) ? ['text' => $validated['notes']] : null,
        ]);

        $order->refresh();

        return redirect()
            ->route('orders.show', $order)
            ->with('status', 'Order updated successfully.');
    }

    public function destroy(Order $order): RedirectResponse
    {
        $order->delete();

        return redirect()
            ->route('orders.index')
            ->with('status', 'Order deleted successfully.');
    }

    public function approve(ApproveOrderRequest $request, Order $order): RedirectResponse
    {
        $this->orderService->approveOrder($order);

        return back()->with('status', 'Order approved successfully.');
    }

    public function deliver(DeliverOrderRequest $request, Order $order): RedirectResponse
    {
        $this->orderService->markDelivered($order);

        return back()->with('status', 'Order marked as delivered.');
    }
}