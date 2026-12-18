@props([
    'name',
    'id',
    'title',
    'description' => null,
    'checked' => false,
])

<div class="flex items-center justify-between gap-4">
    <div>
        <h3 class="text-[18px] font-semibold text-white">{{ $title }}</h3>
        @if ($description)
            <p class="mt-2 text-[14px] leading-[1.6] text-white/55">{{ $description }}</p>
        @endif
    </div>
    <label for="{{ $id }}" class="inline-flex cursor-pointer items-center gap-4">
        <input type="hidden" name="{{ $name }}" value="0">
        <input
            id="{{ $id }}"
            type="checkbox"
            name="{{ $name }}"
            value="1"
            class="sr-only"
            data-switch-toggle
            {{ $checked ? 'checked' : '' }}
        >
        <span data-switch-track class="relative inline-flex h-[34px] w-[72px] shrink-0 rounded-full border border-white/10 {{ $checked ? 'bg-[#5b4ef8]' : 'bg-[#3a4053]' }} transition duration-200">
            <span data-switch-knob class="absolute {{ $checked ? 'left-[42px]' : 'left-[4px]' }} top-1/2 h-[26px] w-[26px] -translate-y-1/2 rounded-full bg-white shadow-[0_8px_18px_rgba(0,0,0,0.22)] transition-all duration-200"></span>
        </span>
        <span class="min-w-[28px] text-[11px] font-semibold uppercase tracking-[0.16em] text-white/82" data-switch-label>
            {{ $checked ? 'ON' : 'OFF' }}
        </span>
    </label>
</div>
