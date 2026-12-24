@props(['inverted' => false])

<a href="{{ url('/') }}" aria-label="RenTo, retour à l'accueil" {{ $attributes->merge(['class' => 'inline-flex items-center gap-3 rounded-lg focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#8FB7FF]']) }}>
    <span @class(['flex size-10 items-center justify-center rounded-[0.85rem]', 'bg-white text-[#0B2341]' => $inverted, 'bg-[#2563EB] text-white' => ! $inverted])>
        <svg class="size-6" viewBox="0 0 28 28" fill="none" aria-hidden="true">
            <path d="M7 21V7h7.3a4.7 4.7 0 0 1 0 9.4H7m7.5 0L21 23M18 4l4 4-4 4" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
    </span>
    <span @class(['text-[1.75rem] leading-none font-semibold tracking-[-0.065em]', 'text-white' => $inverted, 'text-[#0B2341]' => ! $inverted])>RenTo<span @class(['ml-0.5', 'text-[#8FB7FF]' => $inverted, 'text-[#2563EB]' => ! $inverted])>.</span></span>
</a>
