@extends('layouts.master')

@section('title', $classroom->name)

@section('content')
    <div class="container">
        <h1 class="fs-2">{{ Str::upper($classroom->name) }} (#{{ $classroom->id }})<span class="text-dark "> / </span><span
                class="text-primary fs-2">{{__("Classworks")}}</span></h1>
        <hr class="my-2">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li> <i class="fa fa-address-card-o" aria-hidden="false"></i>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form action="{{ route('classrooms.classworks.store', [$classroom->id, 'type' => $type]) }}" method="post">
            @csrf
            @include('classwork._form')
            <button type="submit" class="btn btn-primary">{{__("Create")}}</button>

        </form>
    </div>
@endsection
