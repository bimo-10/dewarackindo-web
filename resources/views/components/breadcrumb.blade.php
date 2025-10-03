<nav aria-label="Breadcrumb" class="breadcrumb">
    <ol class="breadcrumb-list flex items-center space-x-2 text-sm text-gray-600">
        @foreach ($items as $index => $item)
            <li class="breadcrumb-item {{ $loop->last ? 'active' : '' }}">
                @if ($loop->last)
                    <span class="font-medium text-gray-900" aria-current="page">{{ $item['name'] }}</span>
                @else
                    <a href="{{ $item['url'] }}" class="text-blue-600 hover:text-blue-800 transition-colors">
                        {{ $item['name'] }}
                    </a>
                @endif
                @if (!$loop->last)
                    <svg class="w-4 h-4 mx-2 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                            clip-rule="evenodd"></path>
                    </svg>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
