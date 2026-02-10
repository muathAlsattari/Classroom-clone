@props(['title' => null, 'breadcrumbs' => []])

<div class="page-header mb-4">
    @if($title)
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="h2">{{ $title }}</h1>
            <div>@if($slot && $slot->isNotEmpty()){{ $slot }}@endif</div>
        </div>
    @endif
    
    @if(count($breadcrumbs) > 0)
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                @foreach($breadcrumbs as $breadcrumb)
                    @if($loop->last)
                        <li class="breadcrumb-item active" aria-current="page">
                            {{ $breadcrumb['label'] }}
                        </li>
                    @else
                        <li class="breadcrumb-item">
                            <a href="{{ $breadcrumb['url'] }}">{{ $breadcrumb['label'] }}</a>
                        </li>
                    @endif
                @endforeach
            </ol>
        </nav>
    @endif
</div>
