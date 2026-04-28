<form action="{{ $action }}" method="POST">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="row g-3">
        @if (!empty($orders))
            <div class="col-md-6">
                <label for="order_id" class="form-label">Order</label>
                <select name="order_id" id="order_id" class="form-select @error('order_id') is-invalid @enderror" required>
                    <option value="">Select approved order</option>
                    @foreach ($orders as $order)
                        <option value="{{ $order->id }}" @selected(old('order_id', $delivery->order_id) == $order->id)>
                            {{ $order->uuid }} - {{ $order->customer?->display_name }}
                        </option>
                    @endforeach
                </select>
                @error('order_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        @endif

        <div class="col-md-6">
            <label for="driver_id" class="form-label">Delivery Staff</label>
            <select name="driver_id" id="driver_id" class="form-select @error('driver_id') is-invalid @enderror" required>
                <option value="">Select driver</option>
                @foreach ($drivers as $driver)
                    <option value="{{ $driver->id }}" @selected(old('driver_id', $delivery->driver_id) == $driver->id)>{{ $driver->name }}</option>
                @endforeach
            </select>
            @error('driver_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-6">
            <label for="vehicle_info" class="form-label">Vehicle Info</label>
            <input type="text" name="vehicle_info" id="vehicle_info" class="form-control @error('vehicle_info') is-invalid @enderror" value="{{ old('vehicle_info', $delivery->vehicle_info) }}" placeholder="Van, scooter, plate number">
            @error('vehicle_info')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-12 d-flex justify-content-end gap-2 pt-2">
            <a href="{{ route('deliveries.index') }}" class="btn btn-outline-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">{{ $buttonLabel }}</button>
        </div>
    </div>
</form>