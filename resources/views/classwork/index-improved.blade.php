@extends('layouts.app-new')

@section('title', $classroom->name . ' - ' . __('Classworks'))

@section('content')
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h1><i class="fas fa-book"></i> {{ __('Classworks') }}</h1>
                <p class="text-muted">{{ Str::upper($classroom->name) }} <span class="badge bg-info">#{{ $classroom->id }}</span></p>
            </div>
            @can('create', ['App\\Models\Classwork', $classroom])
                <div class="dropdown">
                    <button class="btn btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-plus"></i> {{ __('Create') }}
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('classrooms.classworks.create', [$classroom->id, 'type' => 'assignment']) }}">
                            <i class="fas fa-clipboard"></i> {{ __('Assignment') }}
                        </a></li>
                        <li><a class="dropdown-item" href="{{ route('classrooms.classworks.create', [$classroom->id, 'type' => 'material']) }}">
                            <i class="fas fa-file"></i> {{ __('Material') }}
                        </a></li>
                        <li><a class="dropdown-item" href="{{ route('classrooms.classworks.create', [$classroom->id, 'type' => 'question']) }}">
                            <i class="fas fa-question-circle"></i> {{ __('Question') }}
                        </a></li>
                    </ul>
                </div>
            @endcan
        </div>
    </div>

    <!-- Search Bar -->
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ URL::current() }}" method="get" class="d-flex gap-2">
                <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="{{ __('Search classworks...') }}">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i> {{ __('Search') }}
                </button>
            </form>
        </div>
    </div>

    <!-- Classworks List -->
    @if($classworks->count() > 0)
        <div class="accordion" id="classworksAccordion">
            @foreach ($classworks as $classwork)
                @can('view', ['App\\Models\Classwork', $classwork])
                    <div class="accordion-item mb-3">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" 
                                    data-bs-target="#collapse{{ $classwork->id }}" aria-expanded="false">
                                <span class="badge bg-primary me-2">
                                    <i class="fas fa-{{ $classwork->type === 'assignment' ? 'clipboard' : ($classwork->type === 'question' ? 'question-circle' : 'file') }}"></i>
                                    {{ Str::upper($classwork->type) }}
                                </span>
                                <strong>{{ $classwork->title }}</strong>
                                @if($classwork->published_at)
                                    <small class="text-muted ms-auto">
                                        {{ $classwork->published_at->format('d M Y') }}
                                    </small>
                                @endif
                            </button>
                        </h2>
                        <div id="collapse{{ $classwork->id }}" class="accordion-collapse collapse" 
                             data-bs-parent="#classworksAccordion">
                            <div class="accordion-body">
                                <p class="mb-3">{{ $classwork->description }}</p>

                                @if($classwork->options)
                                    <div class="row mb-3">
                                        @if($classwork->options['grade'] ?? null)
                                            <div class="col-sm-6 mb-2">
                                                <strong><i class="fas fa-star"></i> {{ __('Grade:') }}</strong>
                                                <span class="badge bg-success">{{ $classwork->options['grade'] }}</span>
                                            </div>
                                        @endif
                                        @if($classwork->options['due'] ?? null)
                                            <div class="col-sm-6 mb-2">
                                                <strong><i class="fas fa-calendar"></i> {{ __('Due Date:') }}</strong>
                                                <span class="badge bg-warning text-dark">{{ $classwork->options['due'] }}</span>
                                            </div>
                                        @endif
                                    </div>
                                @endif

                                <hr>

                                <div class="d-flex gap-2 flex-wrap">
                                    <a href="{{ route('classrooms.classworks.show', [$classroom->id, $classwork->id]) }}" 
                                       class="btn btn-sm btn-success">
                                        <i class="fas fa-eye"></i> {{ __('View') }}
                                    </a>

                                    @can('update', $classwork)
                                        <a href="{{ route('classrooms.classworks.edit', [$classroom->id, $classwork->id]) }}" 
                                           class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i> {{ __('Edit') }}
                                        </a>
                                    @endcan

                                    @can('delete', $classwork)
                                        <form action="{{ route('classrooms.classworks.destroy', [$classroom->id, $classwork->id]) }}" 
                                              method="POST" class="d-inline" 
                                              onsubmit="return confirm('{{ __('Are you sure you want to delete this classwork?') }}')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i> {{ __('Delete') }}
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

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-4">
            {{ $classworks->withQueryString()->links() }}
        </div>
    @else
        <div class="card border-0 bg-light">
            <div class="card-body text-center py-5">
                <i class="fas fa-inbox text-muted" style="font-size: 3rem;"></i>
                <h4 class="mt-3">{{ __('No classworks yet') }}</h4>
                <p class="text-muted">{{ __('Create your first classwork to get started') }}</p>
                @can('create', ['App\\Models\Classwork', $classroom])
                    <a href="{{ route('classrooms.classworks.create', [$classroom->id, 'type' => 'assignment']) }}" 
                       class="btn btn-primary mt-3">
                        <i class="fas fa-plus"></i> {{ __('Create Classwork') }}
                    </a>
                @endcan
            </div>
        </div>
    @endif

@endsection
