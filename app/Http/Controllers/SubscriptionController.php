<?php

namespace App\Http\Controllers;

use App\Http\Requests\PauseSubscriptionRequest;
use App\Http\Requests\ResumeSubscriptionRequest;
use App\Http\Requests\StoreSubscriptionRequest;
use App\Http\Requests\UpdateSubscriptionRequest;
use App\Models\Customer;
use App\Models\Package;
use App\Models\Subscription;
use App\Services\SubscriptionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SubscriptionController extends Controller
{
    public function __construct(private readonly SubscriptionService $subscriptionService)
    {
    }

    public function index(Request $request): View
    {
        $subscriptions = Subscription::query()
            ->with(['customer', 'package'])
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('subscriptions.index', compact('subscriptions'));
    }

    public function create(): View
    {
        return view('subscriptions.create', [
            'subscription' => new Subscription(),
            'customers' => Customer::query()->where('customer_type', 'corporate')->orderBy('company_name')->get(),
            'packages' => Package::query()->where('status', 'active')->orderBy('name')->get(),
        ]);
    }

    public function store(StoreSubscriptionRequest $request): RedirectResponse
    {
        $subscription = $this->subscriptionService->createSubscription($request->validated());

        return redirect()->route('subscriptions.show', $subscription)->with('status', 'Subscription created successfully.');
    }

    public function show(Subscription $subscription): View
    {
        $subscription->load(['customer', 'package.menuItems', 'dailyMealRequests.menuItem']);

        return view('subscriptions.show', compact('subscription'));
    }

    public function edit(Subscription $subscription): View
    {
        return view('subscriptions.edit', [
            'subscription' => $subscription,
            'customers' => Customer::query()->where('customer_type', 'corporate')->orderBy('company_name')->get(),
            'packages' => Package::query()->where('status', 'active')->orderBy('name')->get(),
        ]);
    }

    public function update(UpdateSubscriptionRequest $request, Subscription $subscription): RedirectResponse
    {
        $subscription = $this->subscriptionService->updateSubscription($subscription, $request->validated());

        return redirect()->route('subscriptions.show', $subscription)->with('status', 'Subscription updated successfully.');
    }

    public function destroy(Subscription $subscription): RedirectResponse
    {
        $subscription->delete();

        return redirect()->route('subscriptions.index')->with('status', 'Subscription deleted successfully.');
    }

    public function pause(PauseSubscriptionRequest $request, Subscription $subscription): RedirectResponse
    {
        $this->subscriptionService->pauseSubscription($subscription);

        return back()->with('status', 'Subscription paused successfully.');
    }

    public function resume(ResumeSubscriptionRequest $request, Subscription $subscription): RedirectResponse
    {
        $this->subscriptionService->resumeSubscription($subscription);

        return back()->with('status', 'Subscription resumed successfully.');
    }

    public function generateDailyMeals(Subscription $subscription): RedirectResponse
    {
        $this->subscriptionService->generateDailyMealRequestsForSubscription($subscription, now());

        return back()->with('status', 'Daily meal requests generated successfully.');
    }

    public function generateTodayMeals(): RedirectResponse
    {
        $created = $this->subscriptionService->generateDailyMealRequestsForDate(now());

        return back()->with('status', "Generated {$created} daily meal requests for today.");
    }
}