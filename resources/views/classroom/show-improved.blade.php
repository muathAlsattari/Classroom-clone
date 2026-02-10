@extends('layouts.app')

@section('title', $classroom->name)

@section('content')
    <div class="max-w-7xl mx-auto px-4 py-8">
        <!-- Classroom Header -->
        <div class="relative overflow-hidden rounded-xl shadow-lg mb-8 bg-white card-elevated">
            <div class="absolute inset-0 bg-gradient-primary opacity-10"></div>
            
            @if($classroom->cover_image_path)
                <div class="absolute inset-0 h-64">
                    <img src="{{ Storage::disk('public')->url($classroom->cover_image_path) }}"
                         class="w-full h-full object-cover opacity-20" alt="{{ $classroom->name }}">
                </div>
            @else
                <div class="absolute inset-0 h-64 bg-gradient-primary opacity-10"></div>
            @endif
            
            <div class="relative p-8 h-64 flex flex-col justify-between">
                <div>
                    <h1 class="text-4xl font-bold text-gray-900 mb-2">
                        {{ $classroom->name }}
                    </h1>
                    <p class="text-lg text-gray-600">{{ $classroom->subject }}</p>
                    @if($classroom->description)
                        <p class="text-gray-600 mt-2">{{ $classroom->description }}</p>
                    @endif
                </div>
                
                @can('update', $classroom)
                    <div class="flex gap-2">
                        <a href="{{ route('classrooms.edit', $classroom->id) }}" class="inline-flex items-center px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors font-semibold">
                            <i class="fas fa-edit mr-2"></i>{{ __('Edit') }}
                        </a>
                    </div>
                @endcan
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2">
                <!-- Classwork Stream -->
                <div class="card-elevated bg-white rounded-xl shadow-card p-6 mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">
                        <i class="fas fa-stream text-primary-600 mr-2"></i>{{ __('Recent Activity') }}
                    </h2>
                    
                    @if($streams && $streams->count() > 0)
                        <div class="space-y-4">
                            @foreach($streams as $stream)
                                <div class="flex gap-4 pb-4 border-b border-gray-100 last:border-b-0">
                                    <div class="flex-shrink-0">
                                        <div class="w-12 h-12 rounded-full bg-gradient-primary flex items-center justify-center text-white font-bold">
                                            {{ substr($stream->user->name ?? 'U', 0, 1) }}
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 flex-1">
                                        <h3 class="font-semibold text-gray-900">{{ $stream->title ?? 'Activity' }}</h3>
                                        <p class="text-gray-600 text-sm mt-1">{{ Str::limit($stream->description ?? '', 150) }}</p>
                                        <p class="text-gray-500 text-xs mt-2">
                                            <i class="fas fa-clock mr-1"></i>{{ $stream->created_at->diffForHumans() }}
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-12">
                            <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6v6m0 0v6m0-6h6m0 0h6"/>
                            </svg>
                            <p class="text-gray-600">{{ __('No activity yet') }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Classroom Info Card -->
                <div class="card-elevated bg-white rounded-xl shadow-card p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">
                        <i class="fas fa-info-circle text-primary-600 mr-2"></i>{{ __('Information') }}
                    </h3>
                    
                    <div class="space-y-4">
                        <div>
                            <p class="text-sm text-gray-600 font-medium">{{ __('Classroom Code') }}</p>
                            <div class="mt-1 flex items-center gap-2">
                                <code class="bg-gray-100 px-3 py-1 rounded-lg text-sm font-mono text-primary-600">
                                    {{ $classroom->code ?? 'N/A' }}
                                </code>
                                <button onclick="navigator.clipboard.writeText('{{ $classroom->code }}')" class="text-primary-600 hover:text-primary-700">
                                    <i class="fas fa-copy"></i>
                                </button>
                            </div>
                        </div>

                        <div class="border-t border-gray-100 pt-4">
                            <p class="text-sm text-gray-600 font-medium">{{ __('Section') }}</p>
                            <p class="mt-1 font-semibold text-gray-900">{{ $classroom->section }}</p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-600 font-medium">{{ __('Room') }}</p>
                            <p class="mt-1 font-semibold text-gray-900">{{ $classroom->room }}</p>
                        </div>

                        <!-- Stats -->
                        <div class="border-t border-gray-100 pt-4">
                            <div class="grid grid-cols-2 gap-3">
                                <div class="bg-primary-50 rounded-lg p-3 text-center">
                                    <p class="text-2xl font-bold text-primary-600">{{ $classroom->students->count() ?? 0 }}</p>
                                    <p class="text-xs text-gray-600 font-medium">{{ __('Students') }}</p>
                                </div>
                                <div class="bg-accent-50 rounded-lg p-3 text-center">
                                    <p class="text-2xl font-bold text-accent-600">{{ $classroom->classworks->count() ?? 0 }}</p>
                                    <p class="text-xs text-gray-600 font-medium">{{ __('Tasks') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    @can('update', $classroom)
                        <div class="border-t border-gray-100 mt-4 pt-4">
                            <a href="{{ route('classrooms.people', $classroom->id) }}" class="inline-flex items-center justify-center w-full px-4 py-2 bg-primary-50 text-primary-600 rounded-lg hover:bg-primary-100 transition-colors font-semibold text-sm">
                                <i class="fas fa-users mr-2"></i>{{ __('Manage Members') }}
                            </a>
                        </div>
                    @endcan
                </div>

                <!-- Quick Actions -->
                <div class="card-elevated bg-white rounded-xl shadow-card p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">
                        <i class="fas fa-bolt text-yellow-500 mr-2"></i>{{ __('Quick Actions') }}
                    </h3>
                    
                    <div class="space-y-2">
                        @can('create', [\App\Models\Classwork::class, $classroom])
                            <a href="{{ route('classrooms.classworks.index', $classroom->id) }}" class="block w-full px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors font-semibold text-center text-sm">
                                <i class="fas fa-book mr-2"></i>{{ __('Classworks') }}
                            </a>
                            <a href="{{ route('classrooms.classworks.create', [$classroom->id, 'type' => 'assignment']) }}" class="block w-full px-4 py-3 bg-gradient-primary text-white rounded-lg hover:shadow-glow-primary transition-all font-semibold text-center">
                                <i class="fas fa-plus mr-2"></i>{{ __('New Assignment') }}
                            </a>
                        @endcan
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
