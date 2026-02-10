@extends('layouts.app')

@section('title', __('My Classrooms'))

@section('content')
    <div class="max-w-7xl mx-auto px-4 py-8">
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-4xl font-bold text-gray-900 mb-2">
                        <i class="fas fa-book-open text-primary-600 mr-3"></i>{{ __('My Classrooms') }}
                    </h1>
                    <p class="text-gray-600">{{ __('Manage and access your classrooms') }}</p>
                </div>
                <a href="{{ route('classrooms.create') }}" class="inline-flex items-center px-6 py-3 bg-gradient-primary text-white rounded-lg hover:shadow-glow-primary transition-all duration-300">
                    <i class="fas fa-plus mr-2"></i>{{ __('Create Classroom') }}
                </a>
            </div>
        </div>

        <!-- Classrooms Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @forelse ($classrooms as $classroom)
                <div class="group relative overflow-hidden rounded-xl shadow-card hover:shadow-card-hover transition-all duration-300 transform hover:scale-105 bg-white card-elevated">
                    <!-- Image Container -->
                    <div class="relative h-48 overflow-hidden bg-gradient-light">
                        <a href="{{ route('classrooms.show', $classroom->id) }}" class="block h-full">
                            @if($classroom->cover_image_path)
                                <img src="{{ Storage::disk('public')->url($classroom->cover_image_path) }}"
                                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                                    alt="{{ $classroom->name }}">
                            @else
                                <div class="w-full h-full bg-gradient-primary flex items-center justify-center">
                                    <i class="fas fa-book-open text-white text-4xl opacity-20"></i>
                                </div>
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent opacity-0 group-hover:opacity-60 transition-opacity duration-300"></div>
                        </a>
                        <!-- Badge -->
                        <div class="absolute top-3 right-3">
                            <span class="inline-block bg-primary-600 text-white text-xs font-bold px-3 py-1 rounded-full">
                                <i class="fas fa-star mr-1"></i>{{ $classroom->section }}
                            </span>
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="p-6">
                        <a href="{{ route('classrooms.show', $classroom->id) }}" class="block mb-2">
                            <h5 class="text-lg font-bold text-gray-900 truncate group-hover:text-primary-600 transition-colors">
                                {{ $classroom->name }}
                            </h5>
                        </a>
                        <p class="text-sm text-gray-600 mb-2">
                            <i class="fas fa-book mr-2"></i>{{ $classroom->subject }}
                        </p>
                        <p class="text-sm text-gray-600 mb-4">
                            <i class="fas fa-door-open mr-2"></i>{{ __('Room') }}: {{ $classroom->room }}
                        </p>

                        <!-- Stats -->
                        <div class="flex gap-4 mb-4 py-3 border-t border-b border-gray-100">
                            <div class="flex-1 text-center">
                                <p class="text-xs text-gray-600 font-medium">{{ __('Students') }}</p>
                                <p class="text-lg font-bold text-primary-600">{{ $classroom->students->count() ?? 0 }}</p>
                            </div>
                            <div class="flex-1 text-center">
                                <p class="text-xs text-gray-600 font-medium">{{ __('Tasks') }}</p>
                                <p class="text-lg font-bold text-accent-600">{{ $classroom->classworks->count() ?? 0 }}</p>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex gap-2 pt-4 border-t border-gray-100">
                            <a href="{{ route('classrooms.show', $classroom->id) }}" 
                               class="flex-1 text-center py-2 px-3 bg-primary-50 text-primary-600 rounded-lg hover:bg-primary-100 transition-colors text-sm font-medium">
                                <i class="fas fa-arrow-right mr-1"></i>{{ __('View') }}
                            </a>
                            
                            @can('update', [$classroom])
                                <a href="{{ route('classrooms.edit', $classroom->id) }}"
                                   class="py-2 px-3 bg-gray-100 text-gray-600 rounded-lg hover:bg-gray-200 transition-colors text-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                            @endcan

                            @can('delete', [$classroom])
                                <form action="{{ route('classrooms.destroy', $classroom->id) }}" method="post" class="inline">
                                    @csrf
                                    @method('delete')
                                    <button type="submit" class="py-2 px-3 bg-red-100 text-red-600 rounded-lg hover:bg-red-200 transition-colors text-sm"
                                            onclick="return confirm('{{ __('Are you sure?') }}')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            @endcan
                        </div>
                    </div>
                </div>
            @empty
                <!-- Empty State -->
                <div class="col-span-full">
                    <div class="text-center py-12">
                        <svg class="w-24 h-24 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6v6m0 0v6m0-6h6m0 0h6m0 0V6m0 0v12"/>
                        </svg>
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ __('No Classrooms Yet') }}</h3>
                        <p class="text-gray-600 mb-6">{{ __('Create your first classroom to get started') }}</p>
                        <a href="{{ route('classrooms.create') }}" 
                           class="inline-flex items-center px-6 py-3 bg-gradient-primary text-white rounded-lg hover:shadow-glow-primary transition-all duration-300">
                            <i class="fas fa-plus mr-2"></i>{{ __('Create Classroom') }}
                        </a>
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    <style>
        .card-elevated {
            animation: slideInUp 0.4s ease-out;
        }

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 768px) {
            .grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            }
        }
    </style>
@endsection@endsection
