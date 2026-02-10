@extends('layouts.master')

@section('title', 'Edit Classroom')

@section('content')
    <div class="container">
        <h1 class=" fs-4">{{__("Edit Classroom")}}</h1>
        
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form action="{{ route('classrooms.update', $classroom->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('put')
            @include('classroom._form', [
                'btn_lable' => __('Update Classroom')
            ])
        </form>
    </div>
@endsection
