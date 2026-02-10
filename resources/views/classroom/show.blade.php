@extends('layouts.master')

@section('title')

@section('content')

    <div class="container">
        <h1 class="fs-2 fw-bold ">{{ Str::upper($classroom->name) }} (#{{ $classroom->id }})</h1>

        <div class="row">
            <div class="col-md-2">
                <div class="border rounded p-2 text-center my-3">
                    <span class="text-success fs-2">{{ $classroom->code }}</span>
                </div>
            </div>
            <div class="col-md-10">
                <h3 class="fs-4 fw-bold my-2">{{ $classroom->section }}</h3>

                <div>
                    <p>{{ __('Invitation link') }} : <a class="text-primary"
                            href={{ $invitation_link }}>{{ $invitation_link }}</a> </p>
                    <div class="d-flex  justify-content-center">
                        <div class="m-3"><a href={{ route('classrooms.classworks.index', $classroom->id) }}
                                class="btn btn-outline-success">{{ __('Classworks') }}</a> </div>
                        <div class="my-3"><a href={{ route('classrooms.people', $classroom->id) }}
                                class="btn btn-outline-success">{{ __('People') }}</a> </div>
                    </div>
                    <hr>
                    @foreach ($streams as $stream)
                        <div class="border m-2 fs-3 p-2 text-center">

                            <a class="btn fs-3" href="{{ $stream->link }}"> {{ __($stream->content) }}</a>
                        </div>
                    @endforeach
                    {{ $streams->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
