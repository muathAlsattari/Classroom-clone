@extends('layouts.master')

@section('title')

@section('content')
    <div class="container">

        @if (session()->has('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session()->has('dd'))
            <div class="alert alert-danger">
                {{ session('dd') }}
            </div>
        @endif



        <div class="row">
            <div class="col-md-6">
                <div class="accordion accordion-flush border rounded m-4 p-3" id="accordionFlushExample">
                    <h2 class="text-center">{{ __('Teachers') }}</h2>
                    @foreach ($classroom->teachers()->orderBy('name')->get() as $teacher)
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#flush-collapse{{ $teacher->id }}" aria-expanded="false"
                                    aria-controls="flush-collapse{{ $teacher->id }}">
                                    {{ $teacher->name }}
                                </button>
                            </h2>
                            <div id="flush-collapse{{ $teacher->id }}" class="accordion-collapse collapse"
                                data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body">
                                    @can('delete', $classroom)
                                        <form action="{{ route('classrooms.people.destroy', $classroom->id) }}" method="post">
                                            @csrf
                                            @method('delete')
                                            <input type="hidden" name="user_id" value="{{ $teacher->id }}">
                                            <button type="submit" class="btn btn-danger btn-sm"><i class="fa fa-trash"
                                                    aria-hidden="true"></i></button>
                                        </form>
                                    @endcan
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="col-md-6">
                <div class="accordion accordion-flush border rounded m-4 p-3" id="accordionFlushExample">
                    <h2 class="text-center">{{ __('Students') }}</h2>
                    @forelse ($classroom->students as $student)
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#flush-collapse{{ $student->id }}" aria-expanded="false"
                                    aria-controls="flush-collapse{{ $student->id }}">
                                    {{ $student->name }}
                                </button>
                            </h2>
                            <div id="flush-collapse{{ $student->id }}" class="accordion-collapse collapse"
                                data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body">
                                    @can('delete', $classroom)
                                        <form action="{{ route('classrooms.people.destroy', $classroom->id) }}" method="post">
                                            @csrf
                                            @method('delete')
                                            <input type="hidden" name="user_id" value="{{ $student->id }}">
                                            <button type="submit" class="btn btn-danger btn-sm"><i class="fa fa-trash"
                                                    aria-hidden="true"></i></button>
                                        </form>
                                    @endcan
                                </div>
                            </div>
                        </div>
                    @empty
                        <hr>
                        <p class="text-center fs-4">{{ __('No Students found') }}.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
