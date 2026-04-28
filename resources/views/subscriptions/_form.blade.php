<form action="{{ $action }}" method="POST">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="row g-3">
        <div class="col-md-6">
            <label for="customer_id" class="form-label">Customer</label>
            <select name="customer_id" id="customer_id" class="form-select @error('customer_id') is-invalid @enderror" required>
                <option value="">Select customer</option>
                @foreach ($customers as $customer)
                    <option value="{{ $customer->id }}" @selected(old('customer_id', $subscription->customer_id) == $customer->id)>{{ $customer->display_name }}</option>
                @endforeach
            </select>
            @error('customer_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-6">
            <label for="package_id" class="form-label">Package</label>
            <select name="package_id" id="package_id" class="form-select @error('package_id') is-invalid @enderror" required>
                <option value="">Select package</option>
                @foreach ($packages as $package)
                    <option value="{{ $package->id }}" @selected(old('package_id', $subscription->package_id) == $package->id)>{{ $package->name }}</option>
                @endforeach
            </select>
            @error('package_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-4">
            <label for="billing_cycle" class="form-label">Billing Cycle</label>
            <select name="billing_cycle" id="billing_cycle" class="form-select @error('billing_cycle') is-invalid @enderror" required>
                <option value="daily" @selected(old('billing_cycle', $subscription->billing_cycle) === 'daily')>Daily</option>
                <option value="weekly" @selected(old('billing_cycle', $subscription->billing_cycle) === 'weekly')>Weekly</option>
                <option value="monthly" @selected(old('billing_cycle', $subscription->billing_cycle) === 'monthly')>Monthly</option>
            </select>
            @error('billing_cycle')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-4">
            <label for="start_date" class="form-label">Start Date</label>
            <input type="date" name="start_date" id="start_date" class="form-control @error('start_date') is-invalid @enderror" value="{{ old('start_date', optional($subscription->start_date)->format('Y-m-d')) }}" required>
            @error('start_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-4">
            <label for="end_date" class="form-label">End Date</label>
            <input type="date" name="end_date" id="end_date" class="form-control @error('end_date') is-invalid @enderror" value="{{ old('end_date', optional($subscription->end_date)->format('Y-m-d')) }}">
            @error('end_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-12 d-flex justify-content-end gap-2 pt-2">
            <a href="{{ route('subscriptions.index') }}" class="btn btn-outline-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">{{ $buttonLabel }}</button>
        </div>
    </div>
</form>