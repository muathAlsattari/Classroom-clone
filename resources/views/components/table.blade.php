@props(['columns' => [], 'items' => [], 'empty' => null])

<div class="table-responsive">
    <table class="table table-hover">
        <thead class="table-light">
            <tr>
                @foreach($columns as $column)
                    <th>{{ $column }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse($items as $item)
                <tr>
                    @if($slot && $slot->isNotEmpty())
                        {{ $slot }}
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($columns) }}" class="text-center text-muted py-4">
                        {{ $empty ?? __('No items found') }}
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
