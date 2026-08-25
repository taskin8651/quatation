document.addEventListener('DOMContentLoaded', function () {
    const dataEl = document.getElementById('quotation-builder-data');
    if (!dataEl) return;

    const data = JSON.parse(dataEl.textContent);
    const itemsContainer = document.getElementById('items-container');
    const rowTemplate = document.getElementById('item-row-template');
    const addItemBtn = document.getElementById('add-item-row');
    const metaDiscountType = document.getElementById('meta-discount-type');
    const metaDiscountValue = document.getElementById('meta-discount-value');
    const metaShipping = document.getElementById('meta-shipping');

    let rowCounter = 0;
    let recalcTimer = null;

    function debounceRecalculate() {
        clearTimeout(recalcTimer);
        recalcTimer = setTimeout(recalculate, 350);
    }

    function currency(value) {
        return '₹' + Number(value || 0).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function buildCategoryOptions(selectEl) {
        let html = '<option value="">All Categories</option>';
        data.categories.forEach((c) => { html += `<option value="${c.id}">${c.name}</option>`; });
        selectEl.innerHTML = html;
    }

    function buildItemOptions(selectEl, categoryId) {
        let html = '<option value="">Custom line item</option>';
        data.items
            .filter((i) => !categoryId || String(i.category_id) === String(categoryId))
            .forEach((i) => { html += `<option value="${i.id}">${i.name}</option>`; });
        selectEl.innerHTML = html;
    }

    function renderCustomFieldInput(row, rowIndex, field, fieldIndex, existingValue) {
        const wrap = document.createElement('div');
        wrap.className = 'col-md-6 mb-2 custom-field-input';
        const base = `items[${rowIndex}][options][${fieldIndex}]`;
        let control = '';

        const val = existingValue ?? field.default_value ?? '';

        switch (field.field_type) {
            case 'textarea':
                control = `<textarea class="form-control form-control-sm" name="${base}[value]">${val}</textarea>`;
                break;
            case 'select':
            case 'radio': {
                let opts = '<option value="">Select...</option>';
                field.options.forEach((o) => { opts += `<option value="${o.value}" ${o.value === val ? 'selected' : ''}>${o.label}</option>`; });
                control = `<select class="form-select form-select-sm" name="${base}[value]">${opts}</select>`;
                break;
            }
            case 'multiselect':
            case 'checkbox': {
                const selected = String(val).split(',').map((s) => s.trim());
                control = '<div class="d-flex flex-wrap gap-2">';
                field.options.forEach((o, oi) => {
                    const checked = selected.includes(o.value) ? 'checked' : '';
                    control += `<div class="form-check form-check-inline">
                        <input class="form-check-input cf-multi" type="checkbox" value="${o.value}" id="cf-${rowIndex}-${fieldIndex}-${oi}" ${checked}>
                        <label class="form-check-label small" for="cf-${rowIndex}-${fieldIndex}-${oi}">${o.label}</label>
                    </div>`;
                });
                control += `</div><input type="hidden" class="cf-multi-value" name="${base}[value]" value="${val}">`;
                break;
            }
            case 'boolean':
                control = `<select class="form-select form-select-sm" name="${base}[value]">
                    <option value="No" ${val === 'No' ? 'selected' : ''}>No</option>
                    <option value="Yes" ${val === 'Yes' ? 'selected' : ''}>Yes</option>
                </select>`;
                break;
            case 'date':
                control = `<input type="date" class="form-control form-control-sm" name="${base}[value]" value="${val}">`;
                break;
            case 'number':
            case 'decimal':
                control = `<input type="number" step="${field.field_type === 'decimal' ? '0.01' : '1'}" class="form-control form-control-sm" name="${base}[value]" value="${val}">`;
                break;
            case 'file':
                control = `<input type="text" class="form-control form-control-sm" name="${base}[value]" value="${val}" placeholder="Reference / filename (attach separately)">`;
                break;
            default:
                control = `<input type="text" class="form-control form-control-sm" name="${base}[value]" value="${val}">`;
        }

        wrap.innerHTML = `
            <label class="form-label small fw-semibold mb-1">${field.label}${field.is_required ? ' <span class="text-danger">*</span>' : ''}</label>
            <input type="hidden" name="${base}[custom_field_id]" value="${field.id}">
            <input type="hidden" name="${base}[label]" value="${field.label}">
            ${control}`;

        return wrap;
    }

    function renderCustomFields(row, rowIndex, fields, existingOptions) {
        const container = row.querySelector('.row-custom-fields');
        container.innerHTML = '';
        if (!fields || !fields.length) return;

        const wrap = document.createElement('div');
        wrap.className = 'row border-top pt-2 mt-2';
        fields.forEach((field, fieldIndex) => {
            const existing = (existingOptions || []).find((o) => String(o.custom_field_id) === String(field.id));
            wrap.appendChild(renderCustomFieldInput(row, rowIndex, field, fieldIndex, existing ? existing.value : null));
        });
        container.appendChild(wrap);

        // sync checkbox groups into their hidden value field
        container.querySelectorAll('.cf-multi').forEach((cb) => {
            cb.addEventListener('change', function () {
                const group = cb.closest('.custom-field-input');
                const values = Array.from(group.querySelectorAll('.cf-multi:checked')).map((c) => c.value);
                group.querySelector('.cf-multi-value').value = values.join(', ');
            });
        });
    }

    function resolveTierPrice(row, qty) {
        const tiers = JSON.parse(row.dataset.tiers || '[]');
        const match = tiers.find((t) => qty >= t.min_qty && (t.max_qty === null || qty <= t.max_qty));
        return match ? match.price : null;
    }

    function fillRowFromItem(row, rowIndex, item) {
        row.dataset.tiers = JSON.stringify(item.tiers || []);
        row.querySelector('.row-item-id').value = item.id;
        row.querySelector('.row-name').value = item.name;
        row.querySelector('.row-description').value = item.description || '';
        row.querySelector('.row-unit').value = item.unit || 'unit';
        row.querySelector('.row-tax').value = item.tax_rate_id || '';

        const qty = parseFloat(row.querySelector('.row-qty').value) || 1;
        const tierPrice = resolveTierPrice(row, qty);
        row.querySelector('.row-price').value = tierPrice !== null ? tierPrice : item.base_price;

        renderCustomFields(row, rowIndex, item.custom_fields, []);
    }

    function addRow(prefill) {
        const rowIndex = rowCounter++;
        const fragment = rowTemplate.content.cloneNode(true);
        const row = fragment.querySelector('[data-row]');
        row.dataset.index = rowIndex;

        row.querySelectorAll('[data-name]').forEach((el) => {
            el.setAttribute('name', el.dataset.name.replace('__INDEX__', rowIndex));
        });

        buildCategoryOptions(row.querySelector('.row-category'));
        buildItemOptions(row.querySelector('.row-item'), '');

        row.querySelectorAll('.row-tax option[data-template]').forEach((o) => o.remove());
        data.taxRates.forEach((t) => {
            const opt = document.createElement('option');
            opt.value = t.id;
            opt.textContent = `${t.name} (${t.rate}%)`;
            row.querySelector('.row-tax').appendChild(opt);
        });

        itemsContainer.appendChild(fragment);

        if (prefill) {
            const categorySelect = row.querySelector('.row-category');
            if (prefill.category_id) {
                categorySelect.value = prefill.category_id;
                buildItemOptions(row.querySelector('.row-item'), prefill.category_id);
            }
            if (prefill.item_id) row.querySelector('.row-item').value = prefill.item_id;
            row.querySelector('.row-item-id').value = prefill.item_id || '';
            row.querySelector('.row-name').value = prefill.name || '';
            row.querySelector('.row-description').value = prefill.description || '';
            row.querySelector('.row-qty').value = prefill.quantity || 1;
            row.querySelector('.row-unit').value = prefill.unit || 'unit';
            row.querySelector('.row-price').value = prefill.unit_price || 0;
            row.querySelector('.row-discount-type').value = prefill.discount_type || 'fixed';
            row.querySelector('.row-discount-value').value = prefill.discount_value || 0;
            row.querySelector('.row-tax').value = prefill.tax_rate_id || '';

            if (prefill.item_id) {
                const catalogItem = data.items.find((i) => String(i.id) === String(prefill.item_id));
                if (catalogItem) {
                    row.dataset.tiers = JSON.stringify(catalogItem.tiers || []);
                    renderCustomFields(row, rowIndex, catalogItem.custom_fields, prefill.options || []);
                }
            }
        }

        recalculate();
    }

    addItemBtn.addEventListener('click', () => addRow());

    itemsContainer.addEventListener('change', function (e) {
        const row = e.target.closest('[data-row]');
        if (!row) return;
        const rowIndex = row.dataset.index;

        if (e.target.matches('.row-category')) {
            buildItemOptions(row.querySelector('.row-item'), e.target.value);
            row.querySelector('.row-item-id').value = '';
        }

        if (e.target.matches('.row-item')) {
            const itemId = e.target.value;
            row.querySelector('.row-item-id').value = itemId;
            if (!itemId) {
                renderCustomFields(row, rowIndex, [], []);
                return;
            }
            window.axios.get(data.itemDetailsUrl.replace('__ID__', itemId)).then((res) => {
                fillRowFromItem(row, rowIndex, res.data);
                recalculate();
            });
            return;
        }

        if (e.target.matches('.row-qty')) {
            const qty = parseFloat(e.target.value) || 0;
            const tierPrice = resolveTierPrice(row, qty);
            if (tierPrice !== null) row.querySelector('.row-price').value = tierPrice;
        }

        recalculate();
    });

    itemsContainer.addEventListener('input', function (e) {
        if (e.target.matches('.row-qty, .row-price, .row-discount-value')) {
            debounceRecalculate();
        }
    });

    itemsContainer.addEventListener('click', function (e) {
        const row = e.target.closest('[data-row]');
        if (!row) return;

        if (e.target.closest('.row-remove')) {
            if (itemsContainer.querySelectorAll('[data-row]').length > 1) {
                row.remove();
                recalculate();
            }
        }

        if (e.target.closest('.row-duplicate')) {
            addRow({
                item_id: row.querySelector('.row-item-id').value,
                name: row.querySelector('.row-name').value,
                description: row.querySelector('.row-description').value,
                quantity: row.querySelector('.row-qty').value,
                unit: row.querySelector('.row-unit').value,
                unit_price: row.querySelector('.row-price').value,
                discount_type: row.querySelector('.row-discount-type').value,
                discount_value: row.querySelector('.row-discount-value').value,
                tax_rate_id: row.querySelector('.row-tax').value,
            });
        }
    });

    [metaDiscountType, metaDiscountValue, metaShipping].forEach((el) => {
        el.addEventListener('input', debounceRecalculate);
        el.addEventListener('change', recalculate);
    });

    function gatherItems() {
        return Array.from(itemsContainer.querySelectorAll('[data-row]')).map((row) => ({
            item_id: row.querySelector('.row-item-id').value || null,
            name: row.querySelector('.row-name').value,
            quantity: parseFloat(row.querySelector('.row-qty').value) || 0,
            unit_price: parseFloat(row.querySelector('.row-price').value) || 0,
            discount_type: row.querySelector('.row-discount-type').value,
            discount_value: parseFloat(row.querySelector('.row-discount-value').value) || 0,
            tax_rate_id: row.querySelector('.row-tax').value || null,
        }));
    }

    function recalculate() {
        const rows = Array.from(itemsContainer.querySelectorAll('[data-row]'));
        const items = gatherItems();

        window.axios.post(data.calculateUrl, {
            items,
            discount_type: metaDiscountType.value,
            discount_value: parseFloat(metaDiscountValue.value) || 0,
            shipping: parseFloat(metaShipping.value) || 0,
        }).then((res) => {
            const result = res.data;
            rows.forEach((row, i) => {
                const line = result.items[i];
                row.querySelector('.row-total').textContent = line ? currency(line.total) : currency(0);
            });
            document.getElementById('summary-subtotal').textContent = currency(result.subtotal);
            document.getElementById('summary-discount').textContent = '- ' + currency(result.discount_amount);
            document.getElementById('summary-tax').textContent = currency(result.tax_total);
            document.getElementById('summary-shipping').textContent = currency(result.shipping);
            document.getElementById('summary-roundoff').textContent = currency(result.round_off);
            document.getElementById('summary-grandtotal').textContent = currency(result.grand_total);
        }).catch(() => {});
    }

    if (data.existingItems && data.existingItems.length) {
        data.existingItems.forEach((item) => addRow(item));
    } else {
        addRow();
    }
});
