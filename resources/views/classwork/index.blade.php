@extends('layouts.master')

@section('title', $classroom->name)

@section('content')
    <div class="container">
        <h1 class=" fs-2 fw-bold my-2">{{ __('Classworks') }}</h1>
        <h1 class=" fs-2">{{ Str::upper($classroom->name) }} (#{{ $classroom->id }}) / <span class=" text-primary">
                {{ __('Classworks') }}</span></h1>

        @can('create', ['App\\Models\Classwork', $classroom])
            <div class="dropdown my-2">
                <button class=" btn btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    + {{ __('Create') }}
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item"
                            href="{{ route('classrooms.classworks.create', [$classroom->id, 'type' => 'assignment']) }}">{{ __('Assignment') }}</a>
                    </li>
                    <li><a class="dropdown-item"
                            href="{{ route('classrooms.classworks.create', [$classroom->id, 'type' => 'material']) }}">{{ __('Material') }}</a>
                    </li>
                    <li><a class="dropdown-item"
                            href="{{ route('classrooms.classworks.create', [$classroom->id, 'type' => 'question']) }}">{{ __('Question') }}</a>
                    </li>
                </ul>
            </div>
        @endcan
        <hr class="my-3">
        <form action="{{ URL::current() }}" method="get" class="row row-cols-lg-auto g-s align-items-center ">
            <div class="col-12">
                <input type="text" name="search" value="{{ $search }}" class="form-control "
                    placeholder="search...">
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary ">{{ __('Search') }}</button>
            </div>
        </form>

        {{-- @forelse ($classworks as $group)
            <div class="accordion accordion-flush border rounded m-4 p-3" id="accordionFlushExample">
                <h3 class="">{{ Str::ucfirst($group->first()->type) }}
                    <hr>
                </h3> --}}
        <div class="accordion accordion-flush" id="accordionFlushExample">
            @foreach ($classworks as $classworkk)
                @can('view', ['App\\Models\Classwork', $classworkk])
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed rounded border m-2" type="button"
                                data-bs-toggle="collapse" data-bs-target="#flush-collapse{{ $classworkk->id }}"
                                aria-expanded="false" aria-controls="flush-collapse{{ $classworkk->id }}">
                                {{ $classworkk->title }}
                            </button>
                        </h2>
                        <div id="flush-collapse{{ $classworkk->id }}" class="accordion-collapse collapse"
                            data-bs-parent="#accordionFlushExample">
                            <div class="accordion-body">
                                <div class="d-flex justify-content-between">
                                    <div>{{ $classworkk->description }}</div>
                                    <div>
                                        @can('update', ['App\\Models\Classwork', $classworkk])
                                            <a class="btn btn-dark btn-sm"
                                                href="{{ route('classrooms.classworks.edit', [$classworkk->classroom_id, $classworkk->id]) }}">Edit</a>
                                        @endcan
                                        <a class="btn btn-success btn-sm"
                                            href="{{ route('classrooms.classworks.show', [$classworkk->classroom_id, $classworkk->id]) }}">View</a>
                                        @can('delete', ['App\\Models\Classwork', $classworkk])
                                            <form action="{{ route('classrooms.classworks.destroy', [$classworkk->classroom_id, $classworkk->id]) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('هل أنت متأكد من حذف هذا العمل؟');">{{ __('Delete') }}</button>
                                            </form>
                                        @endcan
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endcan
            @endforeach
        </div>
        {{-- </div>
         @empty
            <p class="text-center fs-4">No classworks found.</p>
        @endforelse --}}
        {{ $classworks->withQueryString()->links() }}
    </div>

@endsection

@push('scripts') 

    <script>
        var classroomId="{{ $classroom->id }}";
       
    </script>
   
@endpush




</div>
