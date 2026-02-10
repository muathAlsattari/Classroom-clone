@extends('layouts.master')

@section('title', __('Create Classroom'))

@section('content')
    <div class="container">
        <h1 class="fs-3 fw-bold my-1">{{__('Create Classroom')}}</h1>
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('classrooms.store') }}" method="post" enctype="multipart/form-data">
            @csrf
            @include('classroom._form', [
                'btn_lable' => __('Create Classroom'),
            ])
        </form>
    </div>
@endsection
