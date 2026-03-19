@props([
    'label'    => '',
    'name'     => '',
    'required' => false,
    'hint'     => '',
    'full'     => false,
])

<div class="form-group {{ $full ? 'full' : '' }}">
    @if($label)
        <label class="form-label" for="{{ $name }}">
            {{ $label }}
            @if($required) <span class="req">*</span> @endif
        </label>
    @endif

    {{ $slot }}

    @if($hint)
        <div class="form-hint">{{ $hint }}</div>
    @endif

    @error($name)
        <div class="form-error" role="alert">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            {{ $message }}
        </div>
    @enderror
</div>
