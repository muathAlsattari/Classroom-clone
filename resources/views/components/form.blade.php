@props(['method' => 'POST', 'action', 'submitText' => 'Submit'])

<form method="{{ $method === 'GET' ? 'GET' : 'POST' }}" action="{{ $action }}" {{ $attributes }}>
    @csrf
    @if($method !== 'POST' && $method !== 'GET')
        @method($method)
    @endif
    
    {{ $slot }}
    
    <div class="mt-4 d-flex gap-2">
        <x-button type="submit" variant="primary">
            {{ $submitText }}
        </x-button>
        <a href="{{ back()->getTargetUrl() }}" class="btn btn-secondary">
            {{ __('Cancel') }}
        </a>
    </div>
</form>
