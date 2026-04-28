<form action="{{ $action }}" method="POST" id="payment-form">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    @if ($invoice && empty($showInvoiceSelector))
        <input type="hidden" name="invoice_id" value="{{ $invoice->id }}">
    @endif

    <div class="row g-3">
        <div class="col-md-6">
            <label for="amount" class="form-label">Amount</label>
            <input type="number" step="0.01" min="0.01" name="amount" id="amount" class="form-control @error('amount') is-invalid @enderror" value="{{ old('amount', $payment->amount) }}" required>
            @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-6">
            <label for="method" class="form-label">Method</label>
            <select name="method" id="method" class="form-select @error('method') is-invalid @enderror" required>
                <option value="card" @selected(old('method', $payment->method) === 'card')>Card</option>
                <option value="bank_transfer" @selected(old('method', $payment->method) === 'bank_transfer')>Bank Transfer</option>
                <option value="cash" @selected(old('method', $payment->method) === 'cash')>Cash</option>
                <option value="manual" @selected(old('method', $payment->method) === 'manual')>Manual</option>
            </select>
            @error('method')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-12">
            <label for="transaction_reference" class="form-label">Transaction Reference</label>
            <input type="text" name="transaction_reference" id="transaction_reference" class="form-control @error('transaction_reference') is-invalid @enderror" value="{{ old('transaction_reference', $payment->transaction_reference) }}">
            @error('transaction_reference')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-12 d-flex justify-content-end gap-2">
            <a href="{{ route('payments.index') }}" class="btn btn-outline-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">{{ $buttonLabel }}</button>
        </div>
    </div>
</form>