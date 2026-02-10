@extends('layouts.master')

@section('title', 'Trashed Classrooms')

@section('content')
    <div class="container">
        <h1>Trashed Classrooms</h1>
        @if (session()->has('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="row">
            @foreach ($classrooms as $classroom)
                <div class="col-md-3 ">
                    <div class="card my-4">
                        <img src="{{ Storage::disk('public')->url($classroom->cover_image_path) }}" class="card-img-top"
                            alt="">
                        <div class="card-body ">
                            <h5 class="card-title">{{ $classroom->name }}</h5>
                            <p class="card-text">{{ $classroom->section }} - {{ $classroom->room }}</p>
                            <div class="d-flex justify-content-rounded">
                                <form action="{{ route('classrooms.restore', $classroom->id) }}" method="post">
                                    @csrf
                                    @method('put')
                                    <button type="submit" class=" btn btn-sm btn-success m-3"> Restore</button>
                                </form>
                                <form action="{{ route('classrooms.force-delete', $classroom->id) }}" method="post">
                                    @csrf
                                    @method('delete')
                                    <button type="submit" class=" btn btn-sm btn-danger m-3"> Delete Force</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
