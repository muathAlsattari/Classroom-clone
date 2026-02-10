@props(['label' => null, 'type' => 'button', 'variant' => 'primary', 'size' => 'md', 'disabled' => false, 'icon' => null, 'loading' => false])

@php
    $classes = match($variant) {
        'primary' => 'bg-gradient-primary hover:shadow-glow-primary text-white',
        'accent' => 'bg-gradient-accent hover:shadow-glow-accent text-white',
        'secondary' => 'bg-gray-100 hover:bg-gray-200 text-gray-900 border border-gray-300',
        'ghost' => 'bg-transparent hover:bg-gray-100 text-gray-700',
        'danger' => 'bg-red-100 hover:bg-red-200 text-red-700 border border-red-300',
        'success' => 'bg-green-100 hover:bg-green-200 text-green-700 border border-green-300',
        default => 'bg-primary-600 hover:bg-primary-700 text-white',
    };
    
    $sizeClasses = match($size) {
        'sm' => 'px-3 py-1.5 text-sm',
        'md' => 'px-4 py-2 text-base',
        'lg' => 'px-6 py-3 text-lg',
        'xl' => 'px-8 py-4 text-xl',
        default => 'px-4 py-2 text-base',
    };
@endphp

<button 
    type="{{ $type }}" 
    class="inline-flex items-center gap-2 rounded-lg font-semibold transition-all duration-300 transform hover:scale-105 active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed {{ $classes }} {{ $sizeClasses }}"
    {{ $disabled ? 'disabled' : '' }}
    {{ $attributes }}
>
    @if($icon)
        <span class="inline-block">
            {!! $icon !!}
        </span>
    @endif
    
    @if($label || ($slot && $slot->isNotEmpty()))
        <span class="{{ $loading ? 'opacity-0' : 'opacity-100' }} transition-opacity">
            {{ $slot ?? $label }}
        </span>
    @endif
    
    @if($loading)
        <span class="absolute">
            <svg class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
        </span>
    @endif
</button>
