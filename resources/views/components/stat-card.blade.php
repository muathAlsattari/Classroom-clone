@props(['icon' => null, 'title' => null, 'description' => null, 'badge' => null])

<div class="col">
    <div class="card h-100 shadow-sm">
        <div class="card-body">
            @if($icon)
                <div class="mb-3 text-primary">
                    <i class="fas fa-{{ $icon }} fa-2x"></i>
                </div>
            @endif
            
            <h5 class="card-title">{{ $title }}</h5>
            
            @if($badge)
                <span class="badge bg-primary mb-2">{{ $badge }}</span>
            @endif
            
            @if($description)
                <p class="card-text text-muted">{{ $description }}</p>
            @endif
            
            @if($slot && $slot->isNotEmpty())
                <div class="mt-3">
                    {{ $slot }}
                </div>
            @endif
        </div>
    </div>
</div>
