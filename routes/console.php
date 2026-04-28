<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Services\InvoiceService;
use App\Services\SubscriptionService;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::call(function () {
    app(SubscriptionService::class)->generateDailyMealRequestsForDate(now());
})->dailyAt('00:05');

Schedule::call(function () {
    app(InvoiceService::class)->generateMonthlyInvoices(now()->subMonthNoOverflow()->format('Y-m'));
    app(InvoiceService::class)->markOverdueInvoices();
})->monthlyOn(1, '00:15');
