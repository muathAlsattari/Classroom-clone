@extends('layouts.master')

@section('title', "__('Classrooms')")

@section('content')

    <div class="container">
        <h1 class="fs-2 fw-bold">{{ __('classroom') }}</h1>
        <hr class="my-3">
        @if (session()->has('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        <div class="d-flex justify-content-left">
            <a class="btn btn-primary" href="{{ route('classrooms.create') }}">{{ __('Create Classroom') }}</a>
        </div>
        <div class="row">
            @foreach ($classrooms as $classroom)
                <div class="col-md-3 ">
                    <div class="card my-4">

                        <a href="{{ route('classrooms.show', $classroom->id) }}">
                            <img src="{{ Storage::disk('public')->url($classroom->cover_image_path) }}"
                                class="card-img-top h-100" alt="">
                        </a>
                        <div class="card-body ">


                            <h5 class="card-title fw-bold">{{ $classroom->name }}</h5>
                            <p class="card-text">{{ $classroom->section }} - {{ $classroom->room }}</p>
                            <div class="d-flex justify-content-center mt-3">

                                @can('update', [$classroom])
                                    <a href="{{ route('classrooms.edit', $classroom->id) }}"
                                        class="btn btn-dark btn-sm mx-4 px-3"><i class="fas fa-edit"></i></a>
                                @endcan
                                @can('delete', [$classroom])
                                    <form action="{{ route('classrooms.destroy', $classroom->id) }}" method="post">
                                        @csrf
                                        @method('delete')
                                        <button type="submit" class=" btn btn-sm btn-danger mx-4"><i class="fa fa-trash"
                                                aria-hidden="true"></i></i></button>
                                    </form>
                                @endcan
                            </div>

                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
