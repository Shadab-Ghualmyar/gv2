@extends('layouts.master')

@section('title', $product->exists ? 'Edit product' : 'New product')
@section('heading', $product->exists ? 'Edit product' : 'Add product')

@section('content')



    <div class="card">
        <div class="card-body">

            <form method="POST"
                action="{{ $product->exists ? route('products.update', $product) : route('products.store') }}">

                @csrf

                @if ($product->exists)
                    @method('PUT')
                @endif

                <div class="row g-3">

                    {{-- PRODUCT NAME --}}
                    <div class="col-md-6">
                        <label class="form-label">{{ __('Product name *') }} </label>
                        <input name="name" class="form-control" value="{{ old('name', $product->name) }}" required>
                    </div>

                    {{-- SKU --}}
                    <div class="col-md-6">
                        <label class="form-label">{{ __('SKU / Barcode') }} </label>
                        <input name="sku" class="form-control" value="{{ old('sku', $product->sku) }}">
                    </div>

                    {{-- DESCRIPTION --}}
                    <div class="col-12">
                        <label class="form-label"> {{ __('Description') }}</label>
                        <textarea name="description" class="form-control">{{ old('description', $product->description) }}</textarea>
                    </div>

                    {{-- PURCHASE UNIT --}}
                    <div class="col-md-3">
                        <label class="form-label"> {{ __('Purchase unit') }} *</label>

                        <div class="input-group">
                            <select name="purchase_unit_id" id="purchase_unit_id" class="form-select" required>

                                <option value="">{{ __('Choose purchase unit') }} </option>

                                @foreach ($purchaseUnits as $unit)
                                    <option value="{{ $unit->id }}" @selected(old('purchase_unit_id', $product->purchase_unit_id) == $unit->id)>
                                        {{ __($unit->name) }}
                                    </option>
                                @endforeach

                            </select>

                            <button type="button" class="btn btn-outline-primary"
                                data-toggle-unit-panel="purchaseUnitPanel" title="Add purchase unit">
                                <i class="bi bi-plus-lg"></i>
                                +
                            </button>
                        </div>

                        <div id="purchaseUnitPanel" class="border rounded p-3 mt-2 d-none bg-light w-100">
                            <label for="purchaseUnitName" class="form-label">{{ __("New purchase unit *")}}</label>

                            <div class="purchase-unit-form">
                                <input type="text" id="purchaseUnitName" class="form-control" maxlength="60"
                                    placeholder="Enter purchase unit name (e.g. Carton)">

                                <button type="button" class="btn btn-primary" id="savePurchaseUnit">
                                    <span id="purchaseUnitSaveText">{{__("Add")}}</span>
                                    <span id="purchaseUnitLoading" class="spinner-border spinner-border-sm d-none"
                                        aria-hidden="true"></span>
                                </button>

                                <button type="button" class="btn btn-outline-secondary"
                                    data-close-unit-panel="purchaseUnitPanel">
                                   {{__("Cancel")}}
                                </button>
                            </div>

                            <div class="small text-danger mt-1" id="purchaseUnitError" role="alert"></div>
                        </div>
                    </div>

                    {{-- PURCHASE FACTOR --}}
                    <div class="col-md-3">
                        <label class="form-label">
                            {{ __("Quantity in one purchase unit *") }} 
                        </label>

                        <input type="number" step="0.001" min="0.001" name="purchase_unit_factor" class="form-control"
                            value="{{ old('purchase_unit_factor', $product->purchase_unit_factor ?: 1) }}" required>

                        <small class="text-muted">
                            Example: 12 bottles in one carton.
                        </small>
                    </div>

                    {{-- SELLING UNIT --}}
                    <div class="col-md-3">
                        <label class="form-label">{{__("Selling unit *")}}</label>

                        <div class="input-group">
                            <select name="selling_unit_id" id="selling_unit_id" class="form-select" required>

                                <option value="">Choose selling unit</option>

                                @foreach ($sellingUnits as $unit)
                                    <option value="{{ $unit->id }}" @selected(old('selling_unit_id', $product->selling_unit_id) == $unit->id)>
                                        {{ __($unit->name) }}
                                    </option>
                                @endforeach

                            </select>

                            <button type="button" class="btn btn-outline-primary" data-toggle-unit-panel="sellingUnitPanel"
                                title="Add selling unit">
                                <i class="bi bi-plus-lg"></i> +
                            </button>
                        </div>

                        <div id="sellingUnitPanel" class="border rounded p-3 mt-2 d-none bg-light">
                            <label for="sellingUnitName" class="form-label">New selling unit *</label>
                            <div class="input-group">
                                <input type="text" id="sellingUnitName" class="form-control" maxlength="60"
                                    placeholder="Example: Bottle">
                                <button type="button" class="btn btn-primary" id="saveSellingUnit">
                                    <span id="sellingUnitSaveText">Add</span>
                                    <span id="sellingUnitLoading" class="spinner-border spinner-border-sm d-none"
                                        aria-hidden="true"></span>
                                </button>
                                <button type="button" class="btn btn-outline-secondary"
                                    data-close-unit-panel="sellingUnitPanel">{{__("Cancel")}}</button>
                            </div>
                            <div class="small text-danger mt-1" id="sellingUnitError" role="alert"></div>
                        </div>
                    </div>

                    {{-- SELLING FACTOR --}}
                    <div class="col-md-3">
                        <label class="form-label">
                            {{__("Quantity in one selling unit *")}}
                        </label>

                        <input type="number" step="0.001" min="0.001" name="selling_unit_factor"
                            class="form-control"
                            value="{{ old('selling_unit_factor', $product->selling_unit_factor ?: 1) }}" required>

                        <small class="text-muted">
                            Example: 1 bottle = 1 base unit.
                        </small>
                    </div>

                    {{-- CONVERSION --}}
                    <div class="col-12">
                        <div class="alert alert-info py-2 mb-0">
                            <strong>Automatic conversion:</strong>
                            <span id="conversionPreview">
                                1 purchase unit = 1 selling unit
                            </span>
                        </div>
                    </div>

                    {{-- PURCHASE PRICE --}}
                    <div class="col-md-3">
                        <label class="form-label">{{__("Purchase price *")}}</label>
                        <input type="number" step="0.01" min="0" name="purchase_price" class="form-control"
                            value="{{ old('purchase_price', $product->purchase_price ?? 0) }}" required>
                    </div>

                    {{-- SELLING PRICE --}}
                    <div class="col-md-3">
                        <label class="form-label">{{__("Selling price per selling unit *")}}</label>
                        <input type="number" step="0.01" min="0" name="selling_price" class="form-control"
                            value="{{ old('selling_price', $product->selling_price ?? 0) }}" required>
                    </div>

                    {{-- PURCHASE UNIT SELLING PRICE --}}
                    <div class="col-md-3">
                        <label class="form-label">
                            {{__("Selling price per purchase unit *")}}
                        </label>

                        <input type="number" step="0.01" min="0" name="purchase_unit_selling_price"
                            class="form-control"
                            value="{{ old('purchase_unit_selling_price', $product->purchase_unit_selling_price ?? 0) }}"
                            required>
                    </div>

                    {{-- OPENING STOCK --}}
                    <div class="col-md-3">
                        <label class="form-label">{{__("Opening stock *")}}</label>

                        <input type="number" step="0.001" min="0" name="stock" class="form-control"
                            value="{{ old('stock', $product->stock ?? 0) }}" {{ $product->exists ? 'readonly' : '' }}
                            required>
                    </div>

                    {{-- LOW STOCK --}}
                    <div class="col-md-3">
                        <label class="form-label">{{__("Low stock alert quantity")}}</label>

                        <input type="number" step="0.001" min="0" name="low_stock" class="form-control"
                            value="{{ old('low_stock', $product->low_stock ?? 0) }}" required>
                    </div>

                    {{-- ACTIVE --}}
                    <div class="col-12">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" name="is_active" value="1"
                                id="active" @checked(old('is_active', $product->is_active ?? true))>

                            <label class="form-check-label" for="active">
                                {{__("Active product")}}
                            </label>
                        </div>
                    </div>

                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">
                        {{__("Save product")}}
                    </button>

                    <a href="{{ route('products.index') }}" class="btn btn-light" data-modal-cancel="1">
                        {{__("Cancel")}}
                    </a>
                </div>

            </form>

        </div>
    </div>


    <script>
        (function() {

            'use strict';

            /*
            |--------------------------------------------------------------------------
            | PREVENT DUPLICATE INITIALIZATION
            |--------------------------------------------------------------------------
            */

            if (window.productUnitModalInitialized) {
                return;
            }

            window.productUnitModalInitialized = true;


            /*
            |--------------------------------------------------------------------------
            | ROUTES AND CSRF
            |--------------------------------------------------------------------------
            */

            const purchaseUnitUrl = @json(route('products.units.purchase'));
            const sellingUnitUrl = @json(route('products.units.selling'));
            const csrfToken = @json(csrf_token());

            let activeParentModal = null;


            /*
            |--------------------------------------------------------------------------
            | HELPER: UPDATE CONVERSION
            |--------------------------------------------------------------------------
            */

            function updateConversion() {

                const purchaseInput = document.querySelector(
                    '[name="purchase_unit_factor"]'
                );

                const sellingInput = document.querySelector(
                    '[name="selling_unit_factor"]'
                );

                const purchaseSelect = document.getElementById(
                    'purchase_unit_id'
                );

                const sellingSelect = document.getElementById(
                    'selling_unit_id'
                );

                const preview = document.getElementById(
                    'conversionPreview'
                );

                if (!purchaseInput || !sellingInput ||
                    !purchaseSelect || !sellingSelect || !preview) {
                    return;
                }

                const purchase = parseFloat(purchaseInput.value) || 0;
                const selling = parseFloat(sellingInput.value) || 0;

                const count = selling > 0 ? purchase / selling : 0;

                const purchaseName =
                    purchaseSelect.selectedOptions[0]?.text || 'Purchase unit';

                const sellingName =
                    sellingSelect.selectedOptions[0]?.text || 'Selling unit';

                preview.textContent =
                    '1 ' + purchaseName + ' = ' +
                    count.toFixed(3) + ' ' + sellingName;

            }


            // Inline unit entry avoids nested Bootstrap modals and works inside the
            // product form iframe as well as on a normal page.
            document.addEventListener('click', function(e) {
                const openButton = e.target.closest('[data-toggle-unit-panel]');
                if (openButton) {
                    e.preventDefault();
                    const panel = document.getElementById(openButton.dataset.toggleUnitPanel);
                    if (!panel) return;
                    panel.classList.remove('d-none');
                    const input = panel.querySelector('input');
                    if (input) input.focus();
                    return;
                }

                const closeButton = e.target.closest('[data-close-unit-panel]');
                if (closeButton) {
                    const panel = document.getElementById(closeButton.dataset.closeUnitPanel);
                    if (panel) {
                        panel.classList.add('d-none');
                        const input = panel.querySelector('input');
                        if (input) {
                            input.value = '';
                            input.classList.remove('is-invalid');
                        }
                        const error = panel.querySelector('[role="alert"]');
                        if (error) error.textContent = '';
                    }
                }
            });


            /*
            |--------------------------------------------------------------------------
            | SAVE UNIT USING FETCH
            |--------------------------------------------------------------------------
            */

            async function saveUnit(config) {

                const input = document.getElementById(config.inputId);
                const errorElement = document.getElementById(config.errorId);
                const button = document.getElementById(config.buttonId);
                const saveText = document.getElementById(config.textId);
                const loading = document.getElementById(config.loadingId);

                const name = input.value.trim();

                if (!name) {

                    input.classList.add('is-invalid');
                    errorElement.textContent = config.validationMessage;

                    return;
                }

                button.disabled = true;
                input.classList.remove('is-invalid');

                saveText.textContent = 'Saving...';
                loading.classList.remove('d-none');

                try {

                    const response = await fetch(config.url, {

                        method: 'POST',

                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'X-Requested-With': 'XMLHttpRequest'
                        },

                        body: JSON.stringify({
                            name: name
                        })

                    });

                    const data = await response.json();

                    if (!response.ok) {

                        let message = data.message || config.errorMessage;

                        if (response.status === 422 && data.errors?.name?.[0]) {
                            message = data.errors.name[0];
                        }

                        if (response.status === 419) {
                            message = 'Session expired. Refresh the page and try again.';
                        }

                        throw new Error(message);

                    }

                    if (!data.unit || !data.unit.id) {
                        throw new Error('Invalid server response.');
                    }

                    // Get the correct dropdown.
                    const select = document.getElementById(config.selectId);

                    if (!select) {
                        throw new Error('Unit dropdown not found.');
                    }

                    // Remove duplicate option if it already exists.
                    const existingOption = Array.from(select.options).find(
                        option => option.value == data.unit.id
                    );

                    if (existingOption) {
                        existingOption.remove();
                    }

                    // Add the new unit and select it automatically.
                    const option = new Option(
                        data.unit.name,
                        data.unit.id,
                        true,
                        true
                    );

                    select.add(option);

                    select.value = data.unit.id;

                    select.dispatchEvent(new Event('change', {
                        bubbles: true
                    }));

                    // Clear input.
                    input.value = '';

                    input.classList.remove('is-invalid');

                    errorElement.textContent = '';

                    updateConversion();

                    // Hide the inline entry panel after the unit has been added.
                    const panel = document.getElementById(config.panelId);
                    if (panel) panel.classList.add('d-none');

                } catch (error) {

                    input.classList.add('is-invalid');

                    errorElement.textContent = error.message || config.errorMessage;

                } finally {

                    button.disabled = false;

                    saveText.textContent = config.saveText;

                    loading.classList.add('d-none');

                }

            }


            /*
            |--------------------------------------------------------------------------
            | PURCHASE UNIT BUTTON
            |--------------------------------------------------------------------------
            */

            document.addEventListener('click', function(e) {

                if (!e.target.closest('#savePurchaseUnit')) {
                    return;
                }

                saveUnit({

                    url: purchaseUnitUrl,

                    panelId: 'purchaseUnitPanel',

                    inputId: 'purchaseUnitName',

                    errorId: 'purchaseUnitError',

                    buttonId: 'savePurchaseUnit',

                    textId: 'purchaseUnitSaveText',

                    loadingId: 'purchaseUnitLoading',

                    selectId: 'purchase_unit_id',

                    saveText: 'Save purchase unit',

                    validationMessage: 'Please enter purchase unit name.',

                    errorMessage: 'Unable to save purchase unit.'

                });

            });


            /*
            |--------------------------------------------------------------------------
            | SELLING UNIT BUTTON
            |--------------------------------------------------------------------------
            */

            document.addEventListener('click', function(e) {

                if (!e.target.closest('#saveSellingUnit')) {
                    return;
                }

                saveUnit({

                    url: sellingUnitUrl,

                    panelId: 'sellingUnitPanel',

                    inputId: 'sellingUnitName',

                    errorId: 'sellingUnitError',

                    buttonId: 'saveSellingUnit',

                    textId: 'sellingUnitSaveText',

                    loadingId: 'sellingUnitLoading',

                    selectId: 'selling_unit_id',

                    saveText: 'Save selling unit',

                    validationMessage: 'Please enter selling unit name.',

                    errorMessage: 'Unable to save selling unit.'

                });

            });


            /*
            |--------------------------------------------------------------------------
            | ENTER KEY TO SAVE
            |--------------------------------------------------------------------------
            */

            document.addEventListener('keydown', function(e) {

                if (e.key !== 'Enter') {
                    return;
                }

                if (e.target.id === 'purchaseUnitName') {

                    e.preventDefault();

                    document.getElementById('savePurchaseUnit').click();

                }

                if (e.target.id === 'sellingUnitName') {

                    e.preventDefault();

                    document.getElementById('saveSellingUnit').click();

                }

            });


            /*
            |--------------------------------------------------------------------------
            | CONVERSION PREVIEW EVENTS
            |--------------------------------------------------------------------------
            */

            document.addEventListener('input', function(e) {

                if (
                    e.target.name === 'purchase_unit_factor' ||
                    e.target.name === 'selling_unit_factor'
                ) {
                    updateConversion();
                }

            });

            document.addEventListener('change', function(e) {

                if (
                    e.target.id === 'purchase_unit_id' ||
                    e.target.id === 'selling_unit_id'
                ) {
                    updateConversion();
                }

            });


            // Initial conversion.
            updateConversion();

        })();
    </script>

@endsection
