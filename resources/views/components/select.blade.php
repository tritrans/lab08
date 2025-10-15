@props(['name', 'label', 'options' => [], 'value' => '', 'required' => false, 'placeholder' => ''])

<div class="form-group">
    <label for="{{ $name }}">{{ $label }} @if($required) <span class="required">*</span> @endif</label>
    <select 
        id="{{ $name }}" 
        name="{{ $name }}" 
        @if($required) required @endif
        class="form-control @error($name) is-invalid @enderror"
    >
        <option value="">{{ $placeholder }}</option>
        @foreach($options as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" {{ old($name, $value) == $optionValue ? 'selected' : '' }}>
                {{ $optionLabel }}
            </option>
        @endforeach
    </select>
    @error($name)
        <div class="error-message">{{ $message }}</div>
    @enderror
</div>
