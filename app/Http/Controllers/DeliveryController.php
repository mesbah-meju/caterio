<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDeliveryRequest;
use App\Http\Requests\UpdateDeliveryRequest;
use App\Models\Delivery;
use App\Services\DeliveryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DeliveryController extends Controller
{
    public function __construct(private readonly DeliveryService $deliveryService)
    {
    }

    public function index(Request $request): View
    {
        return view('deliveries.index', [
            'deliveries' => $this->deliveryService->listDeliveriesForUser($request->user(), $request->only(['search', 'status'])),
            'status' => $request->string('status')->toString(),
            'search' => $request->string('search')->toString(),
        ]);
    }

    public function create(): View
    {
        return view('deliveries.create', [
            'delivery' => new Delivery(),
            'orders' => $this->deliveryService->getAssignableOrders(),
            'drivers' => $this->deliveryService->getDeliveryDrivers(),
        ]);
    }

    public function store(StoreDeliveryRequest $request): RedirectResponse
    {
        $delivery = $this->deliveryService->createAssignment($request->validated());

        return redirect()->route('deliveries.show', $delivery)->with('status', 'Delivery assigned successfully.');
    }

    public function show(Delivery $delivery): View
    {
        $delivery->load(['order.customer', 'driver']);

        return view('deliveries.show', compact('delivery'));
    }

    public function edit(Delivery $delivery): View
    {
        $delivery->load(['order.customer', 'driver']);

        return view('deliveries.edit', [
            'delivery' => $delivery,
            'drivers' => $this->deliveryService->getDeliveryDrivers(),
        ]);
    }

    public function update(UpdateDeliveryRequest $request, Delivery $delivery): RedirectResponse
    {
        $this->deliveryService->updateAssignment($delivery, $request->validated());

        return redirect()->route('deliveries.show', $delivery)->with('status', 'Delivery assignment updated successfully.');
    }

    public function assign(Request $request, Delivery $delivery): RedirectResponse
    {
        $this->deliveryService->assignToDriver($request->user(), $delivery);

        return back()->with('status', 'Assignment access verified.');
    }

    public function onTheWay(Request $request, Delivery $delivery): RedirectResponse
    {
        $this->deliveryService->assignToDriver($request->user(), $delivery);
        $this->deliveryService->markOnTheWay($delivery);

        return back()->with('status', 'Delivery marked as on the way.');
    }

    public function markDelivered(Request $request, Delivery $delivery): RedirectResponse
    {
        $this->deliveryService->assignToDriver($request->user(), $delivery);
        $this->deliveryService->markDelivered($delivery);

        return back()->with('status', 'Delivery marked as delivered.');
    }
}