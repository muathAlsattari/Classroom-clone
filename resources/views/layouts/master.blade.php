<!DOCTYPE html>

<html lang="{{ App::currentLocale() }}" dir="{{ App::isLocale('ar') ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/all.min.css') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">


    <title>{{ __('ClassRoom') }}</title>
</head>

<body>
    <header class="mb-5">
        <nav class="navbar navbar-expand-lg bg-body-tertiary rounded" aria-label="Thirteenth navbar example">
            <div class="container-fluid"> <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarsExample11" aria-controls="navbarsExample11" aria-expanded="false"
                    aria-label="Toggle navigation"> <span class="navbar-toggler-icon"></span> </button>
                <div class="collapse navbar-collapse d-lg-flex" id="navbarsExample11"> <a
                        class="navbar-brand col-lg-3 text-primary fs-4 me-0"href="{{ route('classrooms.create') }}">{{ Str::upper(__(config('app.name'))) }}</a>
                    <ul class="navbar-nav col-lg-6 justify-content-lg-center">
                        <li class="nav-item">
                            <a class="btn mx-2 @if (request()->routeIs('classrooms.index')) btn-primary @else btn-outline-primary @endif" aria-current="page"
                                href="{{ route('classrooms.index') }}">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn mx-2 @if (request()->routeIs('classrooms.trashed')) btn-primary @else btn-outline-primary @endif" aria-current="page"
                                href="{{ route('classrooms.trashed') }}">{{ __('Deleted') }}</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn mx-2 @if (request()->routeIs('profile.edit')) btn-primary @else btn-outline-primary @endif" aria-current="page"
                                href="{{ route('profile.edit') }}">Profile</a>
                        </li>
                         <li class="nav-item">
                            <a class="btn mx-2 @if (request()->routeIs('plans.index')) btn-primary @else btn-outline-primary @endif" aria-current="page"
                                href="{{ route('plans.index') }}">Plans</a>
                        </li>
                         {{-- <li class="nav-item">
                            <a class="nav-link @if (request()->routeIs('classrooms.people')) active @endif" aria-current="page"
                                href="{{ route('classrooms.people') }}">people</a>
                        </li> --}}

                        @php
                            $notifications = Auth::user()->unreadNotifications()->limit(5)->get();
                        @endphp
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                Notifications @if ($notifications->count() > 0)
                                    <span class="badge bg-primary">{{ $notifications->count() }}</span>
                                @endif
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="navbarDropdown">

                                @foreach ($notifications as $notification)
                                    <li>
                                        <a class="dropdown-item"
                                            href="{{ $notification->data['link'] }}?nid={{ $notification->id }}">{{ $notification->data['body'] }}
                                            <br>
                                            <small
                                                class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                                        </a>
                                    </li>
                                @endforeach

                            </ul>
                        </li>
                    </ul>
                    <form class="d-flex">
                        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
                        <button class="btn btn-outline-success" type="submit">Search</button>
                    </form>
                </div>
            </div>
        </nav>
        {{-- <nav class="navbar navbar-expand-lg navbar-light bg-light rounded">
            <div class="container d-lg-flex justify-content-lg-between">
                <a class="navbar-brand text-primary fw-bold fs-4"
                    href="{{ route('classrooms.create') }}">{{ Str::upper(__(config('app.name'))) }}</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse " id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                        <li class="nav-item">
                            <a class="nav-link @if (request()->routeIs('classrooms.index')) active @endif" aria-current="page"
                                href="{{ route('classrooms.index') }}">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link @if (request()->routeIs('profile.edit')) active @endif" aria-current="page"
                                href="{{ route('profile.edit') }}">Profile</a>
                        </li>

                        @php
                            $notifications = Auth::user()->unreadNotifications()->limit(5)->get();
                        @endphp
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                notifications @if ($notifications->count() > 0)
                                    <span class="badge bg-primary">{{ $notifications->count() }}</span>
                                @endif
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="navbarDropdown">

                                @foreach ($notifications as $notification)
                                    <li>
                                        <a class="dropdown-item"
                                            href="{{ $notification->data['link'] }}?nid={{ $notification->id }}">{{ $notification->data['body'] }}
                                            <br>
                                            <small
                                                class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                                        </a>
                                    </li>
                                @endforeach

                            </ul>
                        </li>

                    </ul>
                    <form class="d-flex">
                        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
                        <button class="btn btn-outline-success" type="submit">Search</button>
                    </form>
                </div>


            </div>

        </nav> --}}
    </header>
    <main>
        @yield('content')
    </main>
    <div class="container">
        <footer class="d-flex flex-wrap justify-content-between align-items-center py-3 my-4 border-top">
            <div class="col-md-4 d-flex align-items-center">
                <a href="/" class="mb-3 me-2 mb-md-0 text-body-secondary text-decoration-none lh-1">
                    <svg class="bi" width="30" height="24">
                        <use xlink:href="#bootstrap"></use>
                    </svg>
                </a>
                <span class="mb-3 mb-md-0 text-body-secondary">© 2024 Company, Inc</span>
            </div>

            <ul class="nav col-md-4 justify-content-end list-unstyled d-flex">
                <li class="ms-3"><a class="text-body-secondary" href="#"><svg class="bi" width="24"
                            height="24">
                            <use xlink:href="#twitter"></use>
                        </svg></a></li>
                <li class="ms-3"><a class="text-body-secondary" href="#"><svg class="bi" width="24"
                            height="24">
                            <use xlink:href="#instagram"></use>
                        </svg></a></li>
                <li class="ms-3"><a class="text-body-secondary" href="#"><svg class="bi" width="24"
                            height="24">
                            <use xlink:href="#facebook"></use>
                        </svg></a></li>
            </ul>
        </footer>
    </div>
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/all.min.js') }}"></script>

    <script>
        var classroomId
        var userId = "{{ Auth::id() }}";
    </script>
    @stack('scripts')
    @vite(['resources/js/app.js'])

</body>

</html>
