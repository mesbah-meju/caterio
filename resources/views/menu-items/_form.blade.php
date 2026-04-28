<form action="{{ $action }}" method="POST">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="row g-3">
        <div class="col-md-6">
            <label for="name" class="form-label">Name</label>
            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $menuItem->name) }}" required>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-6">
            <label for="sku" class="form-label">SKU</label>
            <input type="text" name="sku" id="sku" class="form-control @error('sku') is-invalid @enderror" value="{{ old('sku', $menuItem->sku) }}">
            @error('sku')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-6">
            <label for="unit_price" class="form-label">Unit Price</label>
            <input type="number" step="0.01" min="0" name="unit_price" id="unit_price" class="form-control @error('unit_price') is-invalid @enderror" value="{{ old('unit_price', $menuItem->unit_price) }}" required>
            @error('unit_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-6">
            <label for="cost" class="form-label">Cost</label>
            <input type="number" step="0.01" min="0" name="cost" id="cost" class="form-control @error('cost') is-invalid @enderror" value="{{ old('cost', $menuItem->cost) }}">
            @error('cost')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-6">
            <label for="preparation_time_minutes" class="form-label">Preparation Time (minutes)</label>
            <input type="number" min="0" name="preparation_time_minutes" id="preparation_time_minutes" class="form-control @error('preparation_time_minutes') is-invalid @enderror" value="{{ old('preparation_time_minutes', $menuItem->preparation_time_minutes) }}">
            @error('preparation_time_minutes')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-6 d-flex align-items-end">
            <div class="form-check form-switch">
                <input type="hidden" name="active" value="0">
                <input class="form-check-input @error('active') is-invalid @enderror" type="checkbox" role="switch" id="active" name="active" value="1" @checked(old('active', $menuItem->active ?? true))>
                <label class="form-check-label" for="active">Active</label>
                @error('active')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="col-12">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" id="description" rows="4" class="form-control @error('description') is-invalid @enderror">{{ old('description', $menuItem->description) }}</textarea>
            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-12 d-flex justify-content-end gap-2 pt-2">
            <a href="{{ route('menu-items.index') }}" class="btn btn-outline-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">{{ $buttonLabel }}</button>
        </div>
    </div>
</form>