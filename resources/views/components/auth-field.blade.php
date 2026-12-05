@props(['name', 'label', 'icon', 'type' => 'text', 'autocomplete' => 'off'])

<div class="auth-field">
    <div class="auth-field-label">
        <label for="{{ $name }}">{{ $label }}</label>
        {{ $aside ?? '' }}
    </div>
    <div class="input-group has-validation">
        <span class="input-group-text"><i class="bi bi-{{ $icon }}" aria-hidden="true"></i></span>
        <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" autocomplete="{{ $autocomplete }}"
               @if ($type !== 'password') value="{{ old($name) }}" @endif
               @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror
               {{ $attributes->class(['form-control', 'is-invalid' => $errors->has($name)]) }} required>
        @error($name)<div class="invalid-feedback" id="{{ $name }}-error">{{ $message }}</div>@enderror
    </div>
</div>
