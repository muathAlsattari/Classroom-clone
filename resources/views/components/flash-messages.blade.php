@props(['type' => 'info'])

@if(session()->has('success'))
    <x-alert type="success">
        {{ session('success') }}
    </x-alert>
@endif

@if(session()->has('error'))
    <x-alert type="error">
        {{ session('error') }}
    </x-alert>
@endif

@if(session()->has('warning'))
    <x-alert type="warning">
        {{ session('warning') }}
    </x-alert>
@endif

@if(session()->has('dd'))
    <x-alert type="error">
        {{ session('dd') }}
    </x-alert>
@endif

@if($errors->any())
    <x-alert type="error">
        <strong>{{ __('Please fix the following errors:') }}</strong>
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </x-alert>
@endif
