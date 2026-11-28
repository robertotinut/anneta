@props([
    'theme' => 'dark', // 'dark' (for dark navy background) or 'light' (for off-white/white background)
    'size' => 'md',    // 'sm', 'md', 'lg'
])

@php
    $textPrimaryClass = $theme === 'dark' ? 'text-white' : 'text-dark-navy';
    $iconSize = match($size) {
        'sm' => 'w-7 h-7',
        'lg' => 'w-11 h-11',
        default => 'w-9 h-9',
    };
    $titleSize = match($size) {
        'sm' => 'text-lg',
        'lg' => 'text-2xl',
        default => 'text-xl',
    };
    $subSize = match($size) {
        'sm' => 'text-[8px] tracking-[0.24em]',
        'lg' => 'text-[11px] tracking-[0.32em]',
        default => 'text-[9px] tracking-[0.28em]',
    };
@endphp

<div {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5 select-none']) }}>
    <!-- ANNETA Geometric Monogram Logo Mark -->
    <div class="{{ $iconSize }} relative shrink-0 flex items-center justify-center">
        <svg viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-full drop-shadow-sm">
            <path d="M7 36L21 6H26L12 36H7Z" fill="url(#anneta-gold-grad-1)" />
            <path d="M22 6L37 36H31.5L19 12L22 6Z" fill="url(#anneta-gold-grad-2)" />
            <path d="M12.5 25.5H29L32 31.5H15.5L12.5 25.5Z" fill="url(#anneta-gold-grad-3)" />
            <defs>
                <linearGradient id="anneta-gold-grad-1" x1="7" y1="6" x2="26" y2="36" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#E8C477" />
                    <stop offset="100%" stop-color="#D5A441" />
                </linearGradient>
                <linearGradient id="anneta-gold-grad-2" x1="22" y1="6" x2="37" y2="36" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#F2D898" />
                    <stop offset="50%" stop-color="#D5A441" />
                    <stop offset="100%" stop-color="#B8852B" />
                </linearGradient>
                <linearGradient id="anneta-gold-grad-3" x1="12.5" y1="25.5" x2="32" y2="31.5" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#E8C477" />
                    <stop offset="100%" stop-color="#C29233" />
                </linearGradient>
            </defs>
        </svg>
    </div>

    <!-- Brand Wordmark -->
    <div class="flex flex-col leading-none">
        <span class="{{ $titleSize }} font-extrabold font-sans {{ $textPrimaryClass }} tracking-wider">ANNETA</span>
        <span class="{{ $subSize }} font-semibold text-champagne-gold uppercase mt-0.5 font-sans">TECHNOLOGIES</span>
    </div>
</div>
