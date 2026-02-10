@extends('layouts.master')

@section('title', __('People Management'))

@section('content')
    <div class="container py-5">
        <x-flash-messages />
        
        <x-page-header 
            title="{{ __('Manage Members') }}"
            :breadcrumbs="[
                ['label' => __('Classrooms'), 'url' => route('classrooms.index')],
                ['label' => $classroom->name, 'url' => route('classrooms.show', $classroom->id)],
                ['label' => __('Members'), 'url' => '']
            ]"
        />

        <div class="row">
            <div class="col-md-6">
                <x-card title="{{ __('Teachers') }}">
                    @if($classroom->teachers()->exists())
                        <div class="list-group">
                            @foreach($classroom->teachers()->orderBy('name')->get() as $teacher)
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-0">{{ $teacher->name }}</h6>
                                        <small class="text-muted">{{ $teacher->email }}</small>
                                    </div>
                                    @can('delete', $classroom)
                                        @if($teacher->id !== $classroom->user_id)
                                            <form action="{{ route('classrooms.people.destroy', $classroom->id) }}" 
                                                  method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <input type="hidden" name="user_id" value="{{ $teacher->id }}">
                                                <button type="submit" class="btn btn-sm btn-danger"
                                                        onclick="return confirm('{{ __('Remove this user?') }}')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    @endcan
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted text-center py-3">{{ __('No teachers yet') }}</p>
                    @endif
                </x-card>
            </div>

            <div class="col-md-6">
                <x-card title="{{ __('Students') }}">
                    @if($classroom->students->count() > 0)
                        <div class="list-group">
                            @foreach($classroom->students->sortBy('name') as $student)
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-0">{{ $student->name }}</h6>
                                        <small class="text-muted">{{ $student->email }}</small>
                                    </div>
                                    @can('delete', $classroom)
                                        <form action="{{ route('classrooms.people.destroy', $classroom->id) }}" 
                                              method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="user_id" value="{{ $student->id }}">
                                            <button type="submit" class="btn btn-sm btn-danger"
                                                    onclick="return confirm('{{ __('Remove this user?') }}')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted text-center py-3">{{ __('No students yet') }}</p>
                    @endif
                </x-card>
            </div>
        </div>
    </div>
@endsection
