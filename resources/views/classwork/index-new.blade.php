@extends('layouts.master')

@section('title', __('Classworks'))

@section('content')
    <div class="container py-5">
        <x-flash-messages />
        
        <x-page-header 
            title="{{ __('Classworks') }}"
            :breadcrumbs="[
                ['label' => __('Classrooms'), 'url' => route('classrooms.index')],
                ['label' => $classroom->name, 'url' => route('classrooms.show', $classroom->id)],
                ['label' => __('Classworks'), 'url' => '']
            ]"
        >
            @can('create', [\App\Models\Classwork::class, $classroom])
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
            @endcan
        </x-page-header>

        <div class="row mb-4">
            <div class="col-md-12">
                <form action="{{ URL::current() }}" method="get" class="d-flex gap-2">
                    <input type="text" name="search" value="{{ $search }}" class="form-control" 
                           placeholder="{{ __('Search classworks...') }}">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> {{ __('Search') }}
                    </button>
                </form>
            </div>
        </div>

        @if($classworks->count() > 0)
            <div class="accordion">
                @foreach($classworks as $classwork)
                    @can('view', [\App\Models\Classwork::class, $classwork])
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" 
                                        data-bs-target="#collapse{{ $classwork->id }}">
                                    <span class="badge bg-info me-2">{{ Str::upper($classwork->type) }}</span>
                                    {{ $classwork->title }}
                                </button>
                            </h2>
                            <div id="collapse{{ $classwork->id }}" class="accordion-collapse collapse" 
                                 data-bs-parent=".accordion">
                                <div class="accordion-body">
                                    <p class="mb-3">{{ $classwork->description }}</p>

                                    @if($classwork->options)
                                        <div class="row mb-3">
                                            @if($classwork->options['grade'] ?? null)
                                                <div class="col-sm-6">
                                                    <strong>{{ __('Grade:') }}</strong>
                                                    <span>{{ $classwork->options['grade'] }}</span>
                                                </div>
                                            @endif
                                            @if($classwork->options['due'] ?? null)
                                                <div class="col-sm-6">
                                                    <strong>{{ __('Due Date:') }}</strong>
                                                    <span>{{ $classwork->options['due'] }}</span>
                                                </div>
                                            @endif
                                        </div>
                                    @endif

                                    <div class="d-flex gap-2">
                                        <a href="{{ route('classrooms.classworks.show', [$classroom->id, $classwork->id]) }}" 
                                           class="btn btn-sm btn-success">
                                            {{ __('View') }}
                                        </a>

                                        @can('update', $classwork)
                                            <a href="{{ route('classrooms.classworks.edit', [$classroom->id, $classwork->id]) }}" 
                                               class="btn btn-sm btn-warning">
                                                {{ __('Edit') }}
                                            </a>
                                        @endcan

                                        @can('delete', $classwork)
                                            <form action="{{ route('classrooms.classworks.destroy', [$classroom->id, $classwork->id]) }}" 
                                                  method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" 
                                                        onclick="return confirm('{{ __('Are you sure?') }}')">
                                                    {{ __('Delete') }}
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endcan
                @endforeach
            </div>

            <div class="mt-4">
                {{ $classworks->links() }}
            </div>
        @else
            <div class="alert alert-info text-center py-5">
                <h4>{{ __('No classworks yet') }}</h4>
                <p class="mb-0">{{ __('Create your first classwork to get started') }}</p>
            </div>
        @endif
    </div>
@endsection
