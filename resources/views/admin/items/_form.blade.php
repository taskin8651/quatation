@csrf
@if ($item->exists ?? false) @method('PUT') @endif

@php $v = fn($field, $default = '') => old($field, $item->{$field} ?? $default); @endphp

<div class="row">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Item Details</h6>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Category <span class="text-danger">*</span></label>
                        <select name="category_id" id="category_id" class="form-select ts-select @error('category_id') is-invalid @enderror" data-placeholder="Search categories..." required>
                            <option value="">Select category</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" {{ $v('category_id') == $cat->id ? 'selected' : '' }}
                                    data-modules='@json($cat->modules->map(fn($m) => ["id" => $m->id, "name" => $m->name]))'>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Module</label>
                        <select name="module_id" id="module_id" class="form-select">
                            <option value="">None</option>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Type <span class="text-danger">*</span></label>
                        <select name="item_type" class="form-select">
                            @foreach (['product' => 'Product', 'service' => 'Service', 'package' => 'Package'] as $value => $label)
                                <option value="{{ $value }}" {{ $v('item_type', 'service') === $value ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-8 mb-3">
                        <label class="form-label fw-semibold">Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" value="{{ $v('name') }}" class="form-control @error('name') is-invalid @enderror" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">SKU</label>
                        <input type="text" name="sku" value="{{ $v('sku') }}" class="form-control @error('sku') is-invalid @enderror">
                        @error('sku')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Slug</label>
                        <input type="text" name="slug" value="{{ $v('slug') }}" class="form-control" placeholder="auto-generated">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Unit <span class="text-danger">*</span></label>
                        <input type="text" name="unit" value="{{ $v('unit', 'unit') }}" class="form-control" placeholder="project, piece, year..." required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Short Description</label>
                    <input type="text" name="short_description" value="{{ $v('short_description') }}" class="form-control" maxlength="500">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Full Description</label>
                    <textarea name="full_description" rows="4" class="form-control">{{ $v('full_description') }}</textarea>
                </div>
                <div class="mb-1">
                    <label class="form-label fw-semibold">Image</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                    @if (!empty($item->image))
                        <img src="{{ route('admin.assets.item', $item) }}" class="mt-2 rounded-3" style="height:60px;">
                    @endif
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h6 class="fw-bold mb-1">Tier Pricing</h6>
                        <p class="text-secondary small mb-0">Optional. Overrides the base price for the matching quantity range.</p>
                    </div>
                    <button type="button" class="btn btn-sm btn-light border" id="add-tier"><i class="bi bi-plus-lg me-1"></i>Add Tier</button>
                </div>
                <div id="tiers-wrapper">
                    @foreach (old('tiers', ($item->prices ?? collect())->map(fn($p) => ['min_qty' => $p->min_qty, 'max_qty' => $p->max_qty, 'price' => $p->price])->all()) as $i => $tier)
                        <div class="row g-2 mb-2 tier-row">
                            <div class="col-3"><input type="number" name="tiers[{{ $i }}][min_qty]" value="{{ $tier['min_qty'] }}" class="form-control" placeholder="Min Qty"></div>
                            <div class="col-3"><input type="number" name="tiers[{{ $i }}][max_qty]" value="{{ $tier['max_qty'] }}" class="form-control" placeholder="Max Qty (blank = ∞)"></div>
                            <div class="col-4"><input type="number" step="0.01" name="tiers[{{ $i }}][price]" value="{{ $tier['price'] }}" class="form-control" placeholder="Price"></div>
                            <div class="col-2"><button type="button" class="btn btn-light border w-100 remove-tier"><i class="bi bi-x"></i></button></div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        @if ($customFields->isNotEmpty())
            <div class="card mb-4">
                <div class="card-body">
                    <h6 class="fw-bold mb-1">Item-Specific Custom Fields</h6>
                    <p class="text-secondary small mb-3">In addition to any fields inherited from the category/module.</p>
                    <div class="row">
                        @foreach ($customFields as $field)
                            <div class="col-md-6">
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" name="custom_field_ids[]" value="{{ $field->id }}" id="cf{{ $field->id }}"
                                        {{ in_array($field->id, old('custom_field_ids', $assignedFieldIds ?? [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="cf{{ $field->id }}">{{ $field->label }} <span class="text-secondary small">({{ $field->field_type }})</span></label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </div>

    <div class="col-lg-4 sticky-sidebar" style="align-self:flex-start;">
        <div class="card mb-4">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Pricing &amp; Tax</h6>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Base Price <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" name="base_price" value="{{ $v('base_price', 0) }}" class="form-control @error('base_price') is-invalid @enderror" required>
                    @error('base_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Cost Price</label>
                    <input type="number" step="0.01" name="cost_price" value="{{ $v('cost_price') }}" class="form-control">
                </div>
                <div class="mb-1">
                    <label class="form-label fw-semibold">Tax Rate</label>
                    <select name="tax_rate_id" class="form-select">
                        <option value="">No Tax</option>
                        @foreach ($taxRates as $rate)
                            <option value="{{ $rate->id }}" {{ $v('tax_rate_id') == $rate->id ? 'selected' : '' }}>{{ $rate->name }} ({{ $rate->rate }}%)</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ $v('sort_order', 0) }}" class="form-control">
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="status" id="status" value="1" {{ $v('status', true) ? 'checked' : '' }}>
                    <label class="form-check-label" for="status">Active</label>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary w-100 mb-2">
            <i class="bi bi-check-lg me-1"></i>{{ ($item->exists ?? false) ? 'Update Item' : 'Create Item' }}
        </button>
        <a href="{{ route('admin.items.index') }}" class="btn btn-light border w-100">Cancel</a>
    </div>
</div>

@push('scripts')
<script>
(function () {
    const categorySelect = document.getElementById('category_id');
    const moduleSelect = document.getElementById('module_id');
    const selectedModuleId = '{{ $v('module_id') }}';

    function populateModules() {
        const option = categorySelect.options[categorySelect.selectedIndex];
        const modules = option && option.dataset.modules ? JSON.parse(option.dataset.modules) : [];
        moduleSelect.innerHTML = '<option value="">None</option>';
        modules.forEach((m) => {
            const opt = document.createElement('option');
            opt.value = m.id;
            opt.textContent = m.name;
            if (String(m.id) === selectedModuleId) opt.selected = true;
            moduleSelect.appendChild(opt);
        });
    }

    categorySelect.addEventListener('change', populateModules);
    populateModules();

    const tiersWrapper = document.getElementById('tiers-wrapper');
    document.getElementById('add-tier').addEventListener('click', function () {
        const index = tiersWrapper.querySelectorAll('.tier-row').length;
        const row = document.createElement('div');
        row.className = 'row g-2 mb-2 tier-row';
        row.innerHTML = `
            <div class="col-3"><input type="number" name="tiers[${index}][min_qty]" class="form-control" placeholder="Min Qty"></div>
            <div class="col-3"><input type="number" name="tiers[${index}][max_qty]" class="form-control" placeholder="Max Qty (blank = ∞)"></div>
            <div class="col-4"><input type="number" step="0.01" name="tiers[${index}][price]" class="form-control" placeholder="Price"></div>
            <div class="col-2"><button type="button" class="btn btn-light border w-100 remove-tier"><i class="bi bi-x"></i></button></div>`;
        tiersWrapper.appendChild(row);
    });
    tiersWrapper.addEventListener('click', function (e) {
        if (e.target.closest('.remove-tier')) e.target.closest('.tier-row').remove();
    });
})();
</script>
@endpush
