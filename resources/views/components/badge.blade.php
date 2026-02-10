@props(['type' => 'primary', 'size' => 'md', 'icon' => null])

@php
    $classes = match($type) {
        'success' => 'bg-green-100 text-green-700 border border-green-200',
        'danger' => 'bg-red-100 text-red-700 border border-red-200',
        'warning' => 'bg-yellow-100 text-yellow-700 border border-yellow-200',
        'info' => 'bg-blue-100 text-blue-700 border border-blue-200',
        'primary' => 'bg-primary-100 text-primary-700 border border-primary-200',
        'accent' => 'bg-accent-100 text-accent-700 border border-accent-200',
        default => 'bg-gray-100 text-gray-700 border border-gray-200',
    };
    
    $sizeClasses = match($size) {
        'sm' => 'px-2 py-1 text-xs',
        'md' => 'px-3 py-1.5 text-sm',
        'lg' => 'px-4 py-2 text-base',
        default => 'px-3 py-1.5 text-sm',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1 rounded-full font-medium transition-all hover:shadow-md $classes $sizeClasses"]) }}>
    @if($icon)
        <span class="inline-block">
            {!! $icon !!}
        </span>
    @endif
    @if($slot && $slot->isNotEmpty())
        {{ $slot }}
    @endif
</span>
