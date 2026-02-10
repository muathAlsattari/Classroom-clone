  @extends('layouts.master')

  @section('title')
      __('Join Classroom')
  @endsection

  @section('content')
      <div class="d-flex align-itme-center justify-content-center vh100">
        <div class="border p-5 text-center">
            <h2 >{{$classroom->name}}</h2>
          <form class="mt-4" action="{{ route('classrooms.join', $classroom->id) }}" method="post">
              @csrf
              <button type="submit" class="btn btn-primary">{{__('Join')}}</button>
          </form>
        </div>
      </div>
  @endsection
