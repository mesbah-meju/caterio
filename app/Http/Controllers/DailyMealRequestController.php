<?php

namespace App\Http\Controllers;

use App\Models\DailyMealRequest;
use App\Services\DailyMealRequestService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DailyMealRequestController extends Controller
{
    public function __construct(private readonly DailyMealRequestService $dailyMealRequestService)
    {
    }

    public function index(Request $request): View
    {
        $subscriptions = $this->dailyMealRequestService->getSubscriptionsForActor($request->user());
        $selectedSubscriptionId = (int) $request->integer('subscription_id', $subscriptions->first()?->id);
        $selectedSubscription = $selectedSubscriptionId
            ? $this->dailyMealRequestService->getSubscriptionByAccess($request->user(), $selectedSubscriptionId)
            : null;

        $month = $this->dailyMealRequestService->getCalendarMonth($request->string('month')->toString() ?: null);
        $requestsByDate = $selectedSubscription
            ? $this->dailyMealRequestService->getRequestsForMonth($selectedSubscription, $month)
            : collect();

        return view('daily-meal-requests.index', [
            'subscriptions' => $subscriptions,
            'selectedSubscription' => $selectedSubscription,
            'month' => $month,
            'requestsByDate' => $requestsByDate,
        ]);
    }

    public function store(Request $request, int $subscriptionId): RedirectResponse
    {
        $subscription = $this->dailyMealRequestService->getSubscriptionByAccess($request->user(), $subscriptionId);
        $this->dailyMealRequestService->validateQuantityAccess($request->user(), $subscription);

        $validated = $this->dailyMealRequestService->validateMonthlyPayload($request->all());

        $saved = $this->dailyMealRequestService->saveMonthlyMealQuantities($subscription, $validated, $request->user()->hasRole('Admin'));

        return back()->with('status', "Saved {$saved} daily meal request(s).");
    }

    public function update(Request $request, DailyMealRequest $dailyMealRequest): RedirectResponse
    {
        $subscription = $dailyMealRequest->subscription()->with('customer')->firstOrFail();
        $this->dailyMealRequestService->validateQuantityAccess($request->user(), $subscription);

        $validated = $this->dailyMealRequestService->validateSingleQuantityPayload($request->all());

        $dailyMealRequest->update([
            'quantity' => $validated['quantity'],
            'notes' => array_merge($dailyMealRequest->notes ?? [], [
                'updated_by' => $request->user()->id,
                'updated_at' => now()->toDateTimeString(),
            ]),
        ]);

        return back()->with('status', 'Daily meal quantity updated successfully.');
    }
}