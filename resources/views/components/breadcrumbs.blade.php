@props(['items' => []])
<nav class="text-sm text-gray-500 dark:text-gray-400 mb-4" aria-label="Breadcrumb">
    <ol class="list-reset flex space-x-1">
        @foreach($items as $index => $item)
            @if($index > 0)
                <span class="mx-1">/</span>
            @endif
            @if(isset($item['url']))
                <a href="{{ $item['url'] }}" class="hover:underline text-gray-600 dark:text-gray-300">{{ $item['label'] }}</a>
            @else
                <span class="text-gray-900 dark:text-gray-100">{{ $item['label'] }}</span>
            @endif
        @endforeach
    </ol>
</nav>