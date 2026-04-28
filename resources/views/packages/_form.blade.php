<form action="{{ $action }}" method="POST">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="row g-3">
        <div class="col-md-6">
            <label for="name" class="form-label">Name</label>
            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $package->name) }}" required>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-6">
            <label for="price" class="form-label">Price</label>
            <input type="number" step="0.01" min="0" name="price" id="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', $package->price) }}" required>
            @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-6">
            <label for="meal_type" class="form-label">Meal Type</label>
            <select name="meal_type" id="meal_type" class="form-select @error('meal_type') is-invalid @enderror" required>
                <option value="breakfast" @selected(old('meal_type', $package->meal_type) === 'breakfast')>Breakfast</option>
                <option value="lunch" @selected(old('meal_type', $package->meal_type) === 'lunch')>Lunch</option>
                <option value="dinner" @selected(old('meal_type', $package->meal_type) === 'dinner')>Dinner</option>
                <option value="snack" @selected(old('meal_type', $package->meal_type) === 'snack')>Snack</option>
            </select>
            @error('meal_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-6">
            <label for="status" class="form-label">Status</label>
            <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                <option value="active" @selected(old('status', $package->status) === 'active')>Active</option>
                <option value="inactive" @selected(old('status', $package->status) === 'inactive')>Inactive</option>
            </select>
            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-12 d-flex justify-content-end gap-2 pt-2">
            <a href="{{ route('packages.index') }}" class="btn btn-outline-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">{{ $buttonLabel }}</button>
        </div>
    </div>
</form>