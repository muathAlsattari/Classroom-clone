@extends('layouts.master')

@section('title', $classroom->name)

@section('content')
    <div class="container">
        <h1 class=" fs-2">{{ Str::upper($classroom->name) }} (#{{ $classroom->id }})
            <span class="text-dark"> / </span>
            <span class="text-primary fs-2">{{__("Classworks")}}</span>
            <span class="text-dark"> / </span>
            <span class=" fs-3">{{$classwork->title}}</span>
        </h1>
        
        <hr class="my-4">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @if (session()->has('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        <form action="{{ route('classrooms.classworks.update', [$classroom->id, $classwork->id, 'type' => $type]) }}" method="post">
            @csrf
            @method('put')
            @include('classwork._form')
            <button type="submit" class="btn btn-primary">{{__("Save")}}</button>

            
        </form>
    </div>
@endsection
