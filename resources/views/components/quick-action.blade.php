@props(['icon' => '', 'label' => '', 'link' => '', 'color' => 'primary'])

<a href="{{ $link }}" class="group relative overflow-hidden rounded-xl p-6 bg-gradient-to-br from-{{ $color }}-50 to-{{ $color }}-100 hover:shadow-lg transition-all duration-300 transform hover:scale-105 border border-{{ $color }}-200 hover:border-{{ $color }}-300">
    <div class="relative z-10 flex flex-col items-center text-center">
        <div class="w-12 h-12 rounded-full bg-white bg-opacity-50 flex items-center justify-center mb-3 group-hover:bg-opacity-100 transition-all group-hover:scale-110">
            <span class="text-{{ $color }}-600 text-xl">
                {!! $icon !!}
            </span>
        </div>
        <p class="font-semibold text-gray-900 text-sm">
            {{ $label }}
        </p>
    </div>
    
    <!-- Animated Background -->
    <div class="absolute inset-0 bg-gradient-to-r from-{{ $color }}-200 via-transparent to-{{ $color }}-200 opacity-0 group-hover:opacity-20 transition-opacity duration-300 -z-10"></div>
</a>
