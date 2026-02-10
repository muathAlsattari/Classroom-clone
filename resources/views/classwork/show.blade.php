@extends('layouts.master')

@section('title', $classroom->name)

@section('content')
    <div class="container">
        <h1 class=" fs-2">{{ Str::upper($classroom->name) }} (#{{ $classroom->id }})
            <span class="text-dark"> / </span>
            <span class="text-primary fs-2">{{ __('Classworks') }}</span>
        </h1>

        <hr class="my-3">
        @if (session()->has('success'))
            <div class="alert alert-success">
               {{ session('success') }}
            </div>
        @endif
        @if (session()->has('erorr'))
            <div class="alert alert-danger">
                {{ session('erorr') }}
            </div>
        @endif
        @if ($errors->any())
            @foreach ($errors->all() as $error)
                <div class="alert alert-danger">
                    {{ $error }}
                </div>
            @endforeach

        @endif

        
        <div class="row">
            <div class="col-md-8 ">
                <div class=" border rounded p-3">
                    <h3 class=" fs-3 my-2 fw-bold">{{ $classwork->title }}</h3>

                    <div class=" fs-3 mb-2 ">
                        <p>{{ $classwork->description }}</p>
                    </div>
                </div>
                <form class="my-2 " action="{{ route('comments.store') }}" method="post">
                    @csrf
                    <input type="hidden" name="id" value="{{ $classwork->id }}">
                    <input type="hidden" name="type" value="classwork">
                    <div class="d-flex">
                        <div class="col-5">
                            <div class="form-floating mb-3">
                                <textarea type="text" name="content" value="" @class(['form-control', 'is-invalid' => $errors->has('comment')]) id="comment"
                                    value="{{ $classwork->comment }}"></textarea>
                                <label for="comment">{{ __('Comment')}}{{ __(' (Optional)') }}</label>
                            </div>
                        </div>
                        <div class=" ms-2">
                            <button type="submit" class="btn btn-primary  ms-2">{{ __('Send') }}</button>
                        </div>
                    </div>
                </form>
                <div class="mt-3">
                    @foreach ($classwork->comments as $comment)
                        <div class="row bg-light">
                            <div class="col-md-1 ">
                                <img src="" alt="">
                            </div>

                            <div class="col-md-11 bg-light">
                                <p class="fc-ligth">By: <span class="fw-bold">{{ $comment->user->name }}</span> .<span
                                        class="">{{ $comment->created_at->diffForHumans(null, true, true) }}</span>
                                </p>
                                <p class="ms-4">{{ $comment->content }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="col-md-4">
                @if (!Gate::allows('create', ['App\\Models\Classwork', $classroom]))
                    <div class="bordred rounded p-3  my-3 bg-light">
                        <h1 class="fw-bold fs-3 text-center">Submit</h1>
                        <ul>
                            @forelse ($submissions as $submission)
                                <li><a target="blank" href="{{ route('submissions.file', $submission->id) }}">File
                                        #{{ $loop->iteration }} </a></li>
                            @empty

                                <form action="{{ route('submissions.store', $classwork->id) }}" method="post"
                                    enctype="multipart/form-data">
                                    @csrf

                                    <div class="form-floating mb-3 bordred rounded">
                                        <input type="file" name="files[]" multiple @class(['form-control ', 'is-invalid' => $errors->has('files')])
                                            id="files" placeholder="Select file">
                                        <label for="files">{{ __('Upload') }} {{ __('File') }}</label>
                                        @error('files')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <button type="submit" class="btn btn-primary">{{ __('Submit') }}</button>
                                </form>
                            @endforelse
                        </ul>
                    </div>
                @endif
            </div>

        </div>
    </div>
@endsection
