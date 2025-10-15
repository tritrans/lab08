@props(['name', 'label', 'type' => 'text', 'value' => '', 'required' => false, 'placeholder' => ''])

<div class="form-group">
    <label for="{{ $name }}">{{ $label }} @if($required) <span class="required">*</span> @endif</label>
    <input 
        type="{{ $type }}" 
        id="{{ $name }}" 
        name="{{ $name }}" 
        value="{{ old($name, $value) }}"
        placeholder="{{ $placeholder }}"
        @if($required) required @endif
        class="form-control @error($name) is-invalid @enderror"
    >
    @error($name)
        <div class="error-message">{{ $message }}</div>
    @enderror
</div>
