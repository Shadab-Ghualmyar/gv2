
<div class="mb-3">
    <label class="form-label">
        {{ __('Name') }} <span class="text-danger">*</span>
    </label>

    <input type="text"
        name="name"
        id="supplierName"
        class="form-control"
        placeholder="{{ __('Enter supplier name') }}"
        required
        maxlength="190">
</div>

<div class="mb-3">
    <label class="form-label">{{ __('Phone') }} <span class="text-danger">*</span></label>

    <input type="text"
        name="phone"
        required
        id="supplierPhone"
        class="form-control"
        placeholder="{{ __('Enter phone number') }}"
        maxlength="40">
</div>

<div class="mb-3">
    <label class="form-label">{{ __('Notes') }}</label>

    <textarea name="notes"
        id="supplierNotes"
        class="form-control"
        rows="3"
        placeholder="{{ __('Enter notes') }}"></textarea>
</div>
