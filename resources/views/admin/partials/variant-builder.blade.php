<hr>
<div class="form-check form-switch mb-3">
    <input class="form-check-input" type="checkbox" name="has_variants" id="hasVariants" value="1"
        {{ old('has_variants', $product->has_variants ?? false) ? 'checked' : '' }}>
    <label class="form-check-label fw-semibold" for="hasVariants">This product has variants</label>
</div>

<div id="variantsSection" class="{{ (old('has_variants', $product->has_variants ?? false)) ? '' : 'd-none' }}">
    <div class="d-flex align-items-center justify-content-between mb-2">
        <label class="form-label mb-0 fw-semibold">Variant Combinations</label>
        <button type="button" class="btn btn-sm btn-outline-primary" id="generateVariantsBtn">
            <i class="bi bi-magic me-1"></i>Generate from Attributes
        </button>
    </div>
    <p class="small text-muted mb-2">Add attributes above, then click "Generate from Attributes" to create variants. Edit SKU, price, and stock for each.</p>

    <div class="table-responsive">
        <table class="table table-bordered table-sm mb-0" id="variantsTable">
            <thead class="table-light">
                <tr>
                    <th style="min-width:140px;">Variant</th>
                    <th style="min-width:120px;">SKU</th>
                    <th style="min-width:100px;">Price</th>
                    <th style="min-width:100px;">Compare Price</th>
                    <th style="min-width:80px;">Stock</th>
                    <th style="min-width:80px;">Weight (kg)</th>
                    <th style="width:40px;"></th>
                </tr>
            </thead>
            <tbody id="variantsTableBody">
                @php
                    $existingVariants = [];
                    if (isset($product) && $product->variants->count() > 0) {
                        $existingVariants = $product->variants;
                    }
                @endphp
                @forelse($existingVariants as $v)
                    @php
                        $valueIds = $v->relationLoaded('attributes') ? $v->attributes->map(fn($va) => [
                            'attribute_id' => $va->attribute_id,
                            'value_id' => $va->attribute_value_id,
                        ])->toArray() : [];
                    @endphp
                    <tr class="variant-row">
                        <td>
                            <input type="text" name="variant_names[]" class="form-control form-control-sm" value="{{ $v->name ?? '' }}" placeholder="e.g. Red / S">
                        </td>
                        <td>
                            <input type="text" name="variant_skus[]" class="form-control form-control-sm" value="{{ $v->sku ?? '' }}" placeholder="e.g. RED-S">
                        </td>
                        <td>
                            <input type="number" step="0.01" name="variant_prices[]" class="form-control form-control-sm" value="{{ $v->price ?? '' }}" placeholder="0.00">
                        </td>
                        <td>
                            <input type="number" step="0.01" name="variant_compare_prices[]" class="form-control form-control-sm" value="{{ $v->compare_price ?? '' }}" placeholder="0.00">
                        </td>
                        <td>
                            <input type="number" name="variant_stocks[]" class="form-control form-control-sm" value="{{ $v->stock_qty ?? 0 }}" placeholder="0">
                        </td>
                        <td>
                            <input type="number" step="0.01" name="variant_weights[]" class="form-control form-control-sm" value="{{ $v->weight ?? '' }}" placeholder="0.00">
                        </td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-outline-danger remove-variant" title="Remove variant"><i class="bi bi-x"></i></button>
                            <input type="hidden" name="variant_value_ids[]" value='{{ json_encode($valueIds) }}'>
                        </td>
                    </tr>
                @empty
                    <tr class="variant-row">
                        <td>
                            <input type="text" name="variant_names[]" class="form-control form-control-sm" placeholder="e.g. Red / S">
                        </td>
                        <td>
                            <input type="text" name="variant_skus[]" class="form-control form-control-sm" placeholder="e.g. RED-S">
                        </td>
                        <td>
                            <input type="number" step="0.01" name="variant_prices[]" class="form-control form-control-sm" placeholder="0.00">
                        </td>
                        <td>
                            <input type="number" step="0.01" name="variant_compare_prices[]" class="form-control form-control-sm" placeholder="0.00">
                        </td>
                        <td>
                            <input type="number" name="variant_stocks[]" class="form-control form-control-sm" value="0" placeholder="0">
                        </td>
                        <td>
                            <input type="number" step="0.01" name="variant_weights[]" class="form-control form-control-sm" placeholder="0.00">
                        </td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-outline-danger remove-variant" title="Remove variant"><i class="bi bi-x"></i></button>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <button type="button" class="btn btn-sm btn-outline-secondary mt-2" id="addVariantRow">
        <i class="bi bi-plus me-1"></i>Add Row Manually
    </button>

    <textarea name="variants" id="variantsJsonField" class="d-none"></textarea>
</div>

@push('scripts')
<script>
    (function() {
        const variantsSection = document.getElementById('variantsSection');
        const variantsBody = document.getElementById('variantsTableBody');
        const variantsJsonField = document.getElementById('variantsJsonField');

        function getAttributes() {
            const attrs = [];
            document.querySelectorAll('input.attribute-select:checked').forEach(cb => {
                const attrId = cb.value;
                if (!attrId) return;
                const nameEl = document.querySelector('label[for="attr_' + attrId + '"]');
                const name = nameEl ? nameEl.textContent.trim() : '';
                const values = [];
                document.querySelectorAll('input[name="attribute_values[' + attrId + '][]"]:checked').forEach(v => {
                    const labelEl = document.querySelector('label[for="val_' + attrId + '_' + v.value + '"]');
                    values.push({ id: v.value, label: labelEl ? labelEl.textContent.trim() : v.value });
                });
                if (name && values.length > 0) {
                    attrs.push({ id: attrId, name, values });
                    var variationsCheckbox = document.querySelector('.use-for-variations[name="use_for_variations[' + attrId + ']"]');
                    if (variationsCheckbox) variationsCheckbox.checked = true;
                }
            });
            if (attrs.length > 0) {
                document.getElementById('hasVariants').checked = true;
                document.getElementById('variantsSection')?.classList.remove('d-none');
                var typeInput = document.querySelector('input[name="type"]');
                if (typeInput) typeInput.value = 'variable';
            }
            return attrs;
        }

        function cartesianProduct(arrays) {
            return arrays.reduce((acc, arr) => {
                return acc.flatMap(a => arr.map(v => [...a, v]));
            }, [[]]);
        }

        function generateVariants() {
            const attrs = getAttributes();
            if (attrs.length === 0) {
                alert('Add at least one attribute with values first.');
                return;
            }

            const valueArrays = attrs.map(a => a.values.map(v => ({ ...v, attrId: a.id })));
            const combinations = cartesianProduct(valueArrays);
            const baseSku = document.querySelector('input[name="sku"]')?.value || '';
            const basePrice = document.querySelector('input[name="price"]')?.value || '';

            variantsBody.innerHTML = '';

            combinations.forEach((combo, index) => {
                const label = combo.map(v => v.label).join(' / ');
                const skuSuffix = combo.map(v => v.label.substring(0, 3).toUpperCase()).join('-');
                const valueIds = combo.map(v => ({ attribute_id: v.attrId, value_id: v.id }));
                const tr = document.createElement('tr');
                tr.className = 'variant-row';
                tr.innerHTML = `
                    <td>
                        <input type="text" name="variant_names[]" class="form-control form-control-sm" value="${label}" placeholder="e.g. Red / S">
                    </td>
                    <td>
                        <input type="text" name="variant_skus[]" class="form-control form-control-sm" value="${baseSku ? baseSku + '-' + skuSuffix : ''}" placeholder="e.g. RED-S">
                    </td>
                    <td>
                        <input type="number" step="0.01" name="variant_prices[]" class="form-control form-control-sm" value="${basePrice}" placeholder="0.00">
                    </td>
                    <td>
                        <input type="number" step="0.01" name="variant_compare_prices[]" class="form-control form-control-sm" placeholder="0.00">
                    </td>
                    <td>
                        <input type="number" name="variant_stocks[]" class="form-control form-control-sm" value="0" placeholder="0">
                    </td>
                    <td>
                        <input type="number" step="0.01" name="variant_weights[]" class="form-control form-control-sm" placeholder="0.00">
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-outline-danger remove-variant" title="Remove variant"><i class="bi bi-x"></i></button>
                        <input type="hidden" name="variant_value_ids[]" value='${JSON.stringify(valueIds)}'>
                    </td>`;
                variantsBody.appendChild(tr);
                tr.querySelector('.remove-variant').addEventListener('click', function() {
                    tr.remove();
                });
            });
        }

        function serializeVariants() {
            const rows = variantsBody.querySelectorAll('.variant-row');
            const variants = [];
            rows.forEach(row => {
                const inputs = row.querySelectorAll('input[type!="hidden"]');
                const hiddenInputs = row.querySelectorAll('input[type="hidden"]');
                const name = inputs[0]?.value || '';
                const sku = inputs[1]?.value || '';
                const price = inputs[2]?.value || '';
                const comparePrice = inputs[3]?.value || '';
                const stock = inputs[4]?.value || '0';
                const weight = inputs[5]?.value || '';
                let valueIds = [];
                hiddenInputs.forEach(h => {
                    if (h.name === 'variant_value_ids[]' && h.value) {
                        try { valueIds = JSON.parse(h.value); } catch(e) {}
                    }
                });
                if (name || sku) {
                    const v = { name };
                    if (sku) v.sku = sku;
                    if (price) v.price = parseFloat(price);
                    if (comparePrice) v.compare_price = parseFloat(comparePrice);
                    v.stock = parseInt(stock) || 0;
                    if (weight) v.weight = parseFloat(weight);
                    if (valueIds.length) v.value_ids = valueIds;
                    variants.push(v);
                }
            });
            variantsJsonField.value = JSON.stringify(variants);
        }

        document.getElementById('generateVariantsBtn')?.addEventListener('click', generateVariants);

        document.querySelectorAll('.use-for-variations').forEach(function(cb) {
            cb.addEventListener('change', function() {
                var anyChecked = document.querySelectorAll('.use-for-variations:checked').length > 0;
                var hv = document.getElementById('hasVariants');
                if (hv && anyChecked) hv.checked = true;
                if (hv && !anyChecked) hv.checked = false;
                variantsSection.classList.toggle('d-none', !hv?.checked);
            });
        });

        document.getElementById('addVariantRow')?.addEventListener('click', function() {
            const tr = document.createElement('tr');
            tr.className = 'variant-row';
            tr.innerHTML = `
                <td>
                    <input type="text" name="variant_names[]" class="form-control form-control-sm" placeholder="e.g. Red / S">
                </td>
                <td>
                    <input type="text" name="variant_skus[]" class="form-control form-control-sm" placeholder="e.g. RED-S">
                </td>
                <td>
                    <input type="number" step="0.01" name="variant_prices[]" class="form-control form-control-sm" placeholder="0.00">
                </td>
                <td>
                    <input type="number" step="0.01" name="variant_compare_prices[]" class="form-control form-control-sm" placeholder="0.00">
                </td>
                <td>
                    <input type="number" name="variant_stocks[]" class="form-control form-control-sm" value="0" placeholder="0">
                </td>
                <td>
                    <input type="number" step="0.01" name="variant_weights[]" class="form-control form-control-sm" placeholder="0.00">
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-outline-danger remove-variant" title="Remove variant"><i class="bi bi-x"></i></button>
                </td>`;
            variantsBody.appendChild(tr);
            tr.querySelector('.remove-variant').addEventListener('click', function() {
                tr.remove();
            });
        });

        document.querySelectorAll('.remove-variant').forEach(btn => {
            btn.addEventListener('click', function() {
                this.closest('.variant-row').remove();
            });
        });

        document.getElementById('hasVariants')?.addEventListener('change', function() {
            variantsSection.classList.toggle('d-none', !this.checked);
            var typeInput = document.querySelector('input[name="type"]');
            if (typeInput) typeInput.value = this.checked ? 'variable' : 'simple';
        });

        document.getElementById('productForm')?.addEventListener('submit', function() {
            serializeVariants();
        });
    })();
</script>
@endpush
