@extends('layouts.master')

@section('title', $classroom->name)

@section('content')
    <div class="container py-5">
        <x-flash-messages />
        
        <x-page-header 
            title="{{ $classroom->name }}"
            :breadcrumbs="[
                ['label' => __('Classrooms'), 'url' => route('classrooms.index')],
                ['label' => $classroom->name, 'url' => '']
            ]"
        >
            @can('update', $classroom)
                <a href="{{ route('classrooms.edit', $classroom->id) }}" class="btn btn-warning btn-sm">
                    <i class="fas fa-edit"></i> {{ __('Edit') }}
                </a>
            @endcan
        </x-page-header>

        <div class="row mb-5">
            <div class="col-md-8">
                <x-card title="{{ __('Stream') }}">
                    @if($streams->count() > 0)
                        <div class="timeline">
                            @foreach($streams as $stream)
                                <div class="timeline-item mb-4 pb-4 border-bottom">
                                    <div class="d-flex">
                                        <div class="flex-shrink-0">
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($stream->classwork->user->name) }}&background=random" 
                                                 alt="avatar" class="rounded-circle" width="40" height="40">
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <h6 class="mb-1">{{ $stream->title }}</h6>
                                            <p class="text-muted small mb-2">{{ $stream->description }}</p>
                                            <small class="text-muted">
                                                {{ $stream->created_at->diffForHumans() }}
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-4">
                            {{ $streams->links() }}
                        </div>
                    @else
                        <div class="text-center text-muted py-5">
                            <p>{{ __('No activity yet') }}</p>
                        </div>
                    @endif
                </x-card>
            </div>

            <div class="col-md-4">
                <x-card title="{{ $classroom->subject }}">
                    <p class="text-muted">{{ $classroom->description }}</p>
                    
                    <hr>
                    
                    <div class="mb-3">
                        <strong>{{ __('Code:') }}</strong>
                        <code class="bg-light p-2 d-block rounded">{{ $classroom->code }}</code>
                    </div>

                    <div class="row g-2 text-center">
                        <div class="col-6">
                            <div class="p-3 bg-light rounded">
                                <div class="h5 mb-0">{{ $classroom->students->count() }}</div>
                                <small class="text-muted">{{ __('Students') }}</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 bg-light rounded">
                                <div class="h5 mb-0">{{ $classroom->classworks->count() }}</div>
                                <small class="text-muted">{{ __('Classworks') }}</small>
                            </div>
                        </div>
                    </div>

                    @can('update', $classroom)
                        <hr>
                        <a href="{{ route('classrooms.people', $classroom->id) }}" class="btn btn-sm btn-outline-primary w-100">
                            {{ __('Manage Members') }}
                        </a>
                    @endcan
                </x-card>
            </div>
        </div>

        @can('create', [\App\Models\Classwork::class, $classroom])
            <div class="mb-5">
                <x-page-header title="{{ __('Classworks') }}">
                    <div class="dropdown">
                        <button class="btn btn-primary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="fas fa-plus"></i> {{ __('Create') }}
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('classrooms.classworks.create', [$classroom->id, 'type' => 'assignment']) }}">
                                {{ __('Assignment') }}
                            </a></li>
                            <li><a class="dropdown-item" href="{{ route('classrooms.classworks.create', [$classroom->id, 'type' => 'material']) }}">
                                {{ __('Material') }}
                            </a></li>
                            <li><a class="dropdown-item" href="{{ route('classrooms.classworks.create', [$classroom->id, 'type' => 'question']) }}">
                                {{ __('Question') }}
                            </a></li>
                        </ul>
                    </div>
                </x-page-header>
            </div>
        @endcan
    </div>
@endsection
