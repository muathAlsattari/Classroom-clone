@extends('layouts.app')

@section('title', __('Create Classroom'))

@section('content')
    <div class="max-w-7xl mx-auto px-4 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-gray-900 mb-2">
                <i class="fas fa-plus-circle text-primary-600 mr-3"></i>{{ __('Create New Classroom') }}
            </h1>
            <p class="text-gray-600">{{ __('Set up a new classroom for your students') }}</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Form -->
            <div class="lg:col-span-2">
                <div class="card-elevated bg-white rounded-xl shadow-card p-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">{{ __('Classroom Information') }}</h2>
                    
                    <form method="POST" action="{{ route('classrooms.store') }}" enctype="multipart/form-data">
                        @csrf
                        
                        <!-- Classroom Name -->
                        <div class="mb-6">
                            <label class="block text-gray-700 font-semibold mb-2">
                                {{ __('Classroom Name') }} <span class="text-red-600">*</span>
                            </label>
                            <input type="text" name="name" placeholder="{{ __('e.g., Mathematics 101') }}" 
                                   class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-primary-600 focus:outline-none transition-colors @error('name') border-red-600 @enderror"
                                   value="{{ old('name') }}" required>
                            @error('name')
                                <p class="text-red-600 text-sm mt-2"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Section -->
                        <div class="mb-6">
                            <label class="block text-gray-700 font-semibold mb-2">
                                {{ __('Section') }} <span class="text-red-600">*</span>
                            </label>
                            <input type="text" name="section" placeholder="{{ __('e.g., Section A, Class 10') }}" 
                                   class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-primary-600 focus:outline-none transition-colors @error('section') border-red-600 @enderror"
                                   value="{{ old('section') }}" required>
                            @error('section')
                                <p class="text-red-600 text-sm mt-2"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Subject -->
                        <div class="mb-6">
                            <label class="block text-gray-700 font-semibold mb-2">
                                {{ __('Subject') }} <span class="text-red-600">*</span>
                            </label>
                            <input type="text" name="subject" placeholder="{{ __('e.g., Mathematics, English, Science') }}" 
                                   class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-primary-600 focus:outline-none transition-colors @error('subject') border-red-600 @enderror"
                                   value="{{ old('subject') }}" required>
                            @error('subject')
                                <p class="text-red-600 text-sm mt-2"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Room -->
                        <div class="mb-6">
                            <label class="block text-gray-700 font-semibold mb-2">
                                {{ __('Room Number') }} <span class="text-red-600">*</span>
                            </label>
                            <input type="text" name="room" placeholder="{{ __('e.g., Room 101, Lab 5') }}" 
                                   class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-primary-600 focus:outline-none transition-colors @error('room') border-red-600 @enderror"
                                   value="{{ old('room') }}" required>
                            @error('room')
                                <p class="text-red-600 text-sm mt-2"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div class="mb-6">
                            <label class="block text-gray-700 font-semibold mb-2">
                                {{ __('Description') }}
                            </label>
                            <textarea name="description" placeholder="{{ __('Describe your classroom, course objectives, etc.') }}" rows="5"
                                      class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-primary-600 focus:outline-none transition-colors @error('description') border-red-600 @enderror">{{ old('description') }}</textarea>
                            @error('description')
                                <p class="text-red-600 text-sm mt-2"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Info Alert -->
                        <div class="bg-blue-100 border-l-4 border-blue-600 text-blue-700 p-4 mb-6 rounded-r-lg">
                            <div class="flex items-center">
                                <i class="fas fa-lightbulb mr-3 text-lg"></i>
                                <span>{{ __('Tip: You can upload a cover image later in the classroom settings.') }}</span>
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="flex gap-4 pt-6 border-t border-gray-200">
                            <button type="submit" class="flex-1 px-6 py-3 bg-gradient-primary text-white rounded-lg hover:shadow-glow-primary transition-all font-semibold">
                                <i class="fas fa-save mr-2"></i>{{ __('Create Classroom') }}
                            </button>
                            <a href="{{ route('classrooms.index') }}" class="flex-1 text-center px-6 py-3 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors font-semibold">
                                {{ __('Cancel') }}
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Tips Sidebar -->
            <div>
                <div class="card-elevated bg-white rounded-xl shadow-card p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">
                        <i class="fas fa-lightbulb text-yellow-500 mr-2"></i>{{ __('Tips & Best Practices') }}
                    </h3>
                    
                    <div class="space-y-4">
                        <div class="flex gap-3">
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center h-8 w-8 rounded-lg bg-primary-100">
                                    <i class="fas fa-check text-primary-600"></i>
                                </div>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900">{{ __('Use a descriptive name') }}</p>
                                <p class="text-gray-600 text-sm">{{ __('Help students find your classroom easily') }}</p>
                            </div>
                        </div>

                        <div class="flex gap-3">
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center h-8 w-8 rounded-lg bg-accent-100">
                                    <i class="fas fa-check text-accent-600"></i>
                                </div>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900">{{ __('Include section level') }}</p>
                                <p class="text-gray-600 text-sm">{{ __('Specify the section or class in the field') }}</p>
                            </div>
                        </div>

                        <div class="flex gap-3">
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center h-8 w-8 rounded-lg bg-blue-100">
                                    <i class="fas fa-check text-blue-600"></i>
                                </div>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900">{{ __('Write a clear description') }}</p>
                                <p class="text-gray-600 text-sm">{{ __('Explain what students will learn') }}</p>
                            </div>
                        </div>

                        <div class="flex gap-3">
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center h-8 w-8 rounded-lg bg-green-100">
                                    <i class="fas fa-check text-green-600"></i>
                                </div>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900">{{ __('Edit anytime') }}</p>
                                <p class="text-gray-600 text-sm">{{ __('You can always update these details later') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
