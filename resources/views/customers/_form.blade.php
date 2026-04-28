@php
    $customer = $customer ?? null;
    $isCorporate = old('customer_type', $customer->customer_type ?? 'individual') === 'corporate';
@endphp

<form action="{{ $action }}" method="POST" class="needs-validation">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="row g-3">
        <div class="col-md-4">
            <label for="customer_type" class="form-label">Customer Type</label>
            <select name="customer_type" id="customer_type" class="form-select @error('customer_type') is-invalid @enderror" required>
                <option value="individual" @selected(old('customer_type', $customer->customer_type ?? 'individual') === 'individual')>Individual</option>
                <option value="corporate" @selected(old('customer_type', $customer->customer_type ?? 'individual') === 'corporate')>Corporate</option>
            </select>
            @error('customer_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
<input type="hidden" name="uuid" value="{{ old('uuid', $customer->uuid ?? \Illuminate\Support\Str::uuid()) }}">
        <div class="col-md-8 corporate-field">
            <label for="company_name" class="form-label">Company Name</label>
            <input type="text" name="company_name" id="company_name" class="form-control @error('company_name') is-invalid @enderror" value="{{ old('company_name', $customer->company_name) }}" placeholder="Corporate company name">
            @error('company_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-6">
            <label for="contact_person" class="form-label">Contact Person</label>
            <input type="text" name="contact_person" id="contact_person" class="form-control @error('contact_person') is-invalid @enderror" value="{{ old('contact_person', $customer->contact_person) }}" placeholder="Primary contact name" required>
            @error('contact_person')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-6">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $customer->email) }}" placeholder="name@example.com">
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-6">
            <label for="phone" class="form-label">Phone</label>
            <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $customer->phone) }}" placeholder="Phone number">
            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-12 corporate-field">
            <label for="billing_address" class="form-label">Billing Address</label>
            <textarea name="billing_address" id="billing_address" rows="3" class="form-control @error('billing_address') is-invalid @enderror" placeholder="Billing address">{{ old('billing_address', $customer->billing_address) }}</textarea>
            @error('billing_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-12 d-flex justify-content-end gap-2 pt-2">
            <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">{{ $buttonLabel }}</button>
        </div>
    </div>
</form>

<script>
    (function () {
        const customerType = document.getElementById('customer_type');
        const corporateFields = document.querySelectorAll('.corporate-field');

        const toggleCorporateFields = () => {
            const isCorporate = customerType.value === 'corporate';
            corporateFields.forEach((field) => {
                field.classList.toggle('d-none', !isCorporate);
            });
        };

        customerType.addEventListener('change', toggleCorporateFields);
        toggleCorporateFields();
    })();
</script>