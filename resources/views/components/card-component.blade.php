@props(['title', 'description' => null, 'icon' => null, 'color' => 'primary', 'link' => null, 'action' => null])

<div class="group relative overflow-hidden rounded-xl shadow-card hover:shadow-card-hover transition-all duration-300 transform hover:scale-105 bg-white card-elevated">
    <!-- Background Gradient -->
    <div class="absolute inset-0 bg-gradient-light opacity-0 group-hover:opacity-50 transition-opacity duration-300"></div>
    
    <!-- Icon Background -->
    @if($icon)
        <div class="absolute top-4 right-4 opacity-10 text-6xl">
            {!! $icon !!}
        </div>
    @endif
    
    <!-- Content -->
    <div class="relative p-6">
        <!-- Header -->
        <div class="flex items-start justify-between mb-4">
            <div>
                @if($icon)
                    <div class="w-12 h-12 rounded-lg bg-{{ $color }}-100 flex items-center justify-center mb-3 group-hover:scale-110 transition-transform">
                        <span class="text-{{ $color }}-600 text-lg">
                            {!! $icon !!}
                        </span>
                    </div>
                @endif
                
                <h3 class="text-lg font-bold text-gray-900 group-hover:text-{{ $color }}-600 transition-colors">
                    {{ $title }}
                </h3>
            </div>
        </div>
        
        <!-- Description -->
        @if($description)
            <p class="text-sm text-gray-600 mb-4 line-clamp-2">
                {{ $description }}
            </p>
        @endif
        
        <!-- Slot Content -->
        @if($slot && $slot->isNotEmpty())
            <div class="mb-4 text-sm text-gray-700">
                {{ $slot }}
            </div>
        @endif
        
        <!-- Action Button -->
        @if($link || $action)
            <div class="flex items-center gap-2 pt-4 border-t border-gray-100">
                @if($link)
                    <a href="{{ $link }}" class="flex-1 inline-flex items-center justify-center py-2 px-3 bg-{{ $color }}-50 text-{{ $color }}-600 rounded-lg hover:bg-{{ $color }}-100 transition-colors text-sm font-medium group/btn">
                        <span>{{ $action ?? 'View' }}</span>
                        <svg class="w-4 h-4 ms-2 group-hover/btn:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                @else
                    <button type="button" onclick="{{ $action }}" class="flex-1 inline-flex items-center justify-center py-2 px-3 bg-{{ $color }}-50 text-{{ $color }}-600 rounded-lg hover:bg-{{ $color }}-100 transition-colors text-sm font-medium">
                        Action
                    </button>
                @endif
            </div>
        @endif
    </div>
</div>
