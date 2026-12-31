@props([
    'brandName' => 'Dewa Motekar',
    'brandLogo' => null,
])

<div class="dm-brand flex items-center gap-3 py-1">
    @if($brandLogo)
        <div class="dm-brand-mark flex h-9 w-9 shrink-0 items-center justify-center overflow-hidden rounded-full ring-2 ring-[#b08b48]/50">
            <img src="{{ $brandLogo }}" alt="{{ $brandName }}" class="h-full w-full object-cover">
        </div>
    @else
        <div class="dm-brand-mark flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-sm font-bold text-[#e5cfa0] ring-2 ring-[#b08b48]/50"
            style="background: linear-gradient(135deg, #9e1b32, #4c0f1b);">
            DM
        </div>
    @endif

    <div class="flex flex-col leading-tight">
        <span class="dm-brand-title text-base font-bold tracking-tight text-stone-900 dark:text-stone-100">
            {{ $brandName }}
        </span>
        <span class="text-[10px] font-semibold uppercase tracking-[0.18em] text-[#9e1b32] dark:text-[#e5cfa0]">
            Studio Admin
        </span>
    </div>
</div>
