@props([
    'name',
    'label',
    'type' => 'text',
    'autocomplete' => null,
    'required' => true,
    'hint' => null,
])

@php
    $hasError = $errors->has($name);
    $descriptionIds = trim(($hint ? $name.'-hint ' : '').($hasError ? $name.'-error' : ''));
    $oldValue = $type === 'password' ? '' : old($name, '');
@endphp

<div class="flex flex-col gap-2" data-auth-field>
    <label for="{{ $name }}" class="flex items-baseline gap-2 text-sm font-medium text-[#0B2341]">
        {{ $label }}
        @if (! $required)
            <span class="text-xs font-normal text-[#64748B]">facultatif</span>
        @endif
    </label>

    <div class="relative">
        <input
            id="{{ $name }}"
            name="{{ $name }}"
            type="{{ $type }}"
            @if ($type !== 'password') value="{{ is_scalar($oldValue) ? $oldValue : '' }}" @endif
            @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif
            @required($required)
            aria-invalid="{{ $hasError ? 'true' : 'false' }}"
            @if ($descriptionIds !== '') aria-describedby="{{ $descriptionIds }}" @endif
            {{ $attributes->class([
                'block h-12 w-full rounded-xl border bg-white px-4 text-base text-[#0B2341] outline-none transition-[border-color,box-shadow] placeholder:text-[#94A3B8] focus:border-[#2563EB] focus:ring-4 focus:ring-[#2563EB]/10',
                'pr-24' => $type === 'password',
                'border-[#DCE5EF]' => ! $hasError,
                'border-red-500' => $hasError,
            ]) }}
        >

        @if ($type === 'password')
            <button
                type="button"
                class="absolute top-1.5 right-1.5 flex min-h-9 items-center justify-center rounded-lg px-3 text-xs font-medium text-[#64748B] transition-colors hover:bg-[#EDF4FF] hover:text-[#0B2341] focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-[#2563EB]"
                aria-controls="{{ $name }}"
                aria-label="Afficher le mot de passe"
                aria-pressed="false"
                data-password-toggle
                hidden
            >Afficher</button>
        @endif
    </div>

    @if ($hint)
        <p id="{{ $name }}-hint" class="text-xs leading-5 text-[#64748B]">{{ $hint }}</p>
    @endif

    @error($name)
        <p id="{{ $name }}-error" class="text-sm leading-5 text-red-700">{{ $message }}</p>
    @enderror
</div>

@if ($type === 'password')
    @pushOnce('scripts', 'auth-password-visibility')
        <script>
            document.querySelectorAll('[data-password-toggle]').forEach((button) => {
                const input = document.getElementById(button.getAttribute('aria-controls'));

                if (!input) {
                    return;
                }

                button.hidden = false;
                button.addEventListener('click', () => {
                    const isVisible = input.type === 'password';
                    input.type = isVisible ? 'text' : 'password';
                    button.textContent = isVisible ? 'Masquer' : 'Afficher';
                    button.setAttribute('aria-label', isVisible ? 'Masquer le mot de passe' : 'Afficher le mot de passe');
                    button.setAttribute('aria-pressed', String(isVisible));
                });
            });
        </script>
    @endPushOnce
@endif
