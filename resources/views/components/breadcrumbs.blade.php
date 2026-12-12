@props(['items' => []])

@if(count($items) > 1)
    <nav aria-label="Breadcrumb">
        <ol class="flex flex-wrap items-center gap-2 text-sm text-gray-600">
            @foreach($items as $item)
                <li class="flex items-center gap-2">
                    @if(!$loop->first)
                        <span aria-hidden="true">/</span>
                    @endif

                    @if($item['url'] && !$loop->last)
                        <a href="{{ $item['url'] }}" class="hover:underline">
                            {{ $item['label'] }}
                        </a>
                    @else
                        <span aria-current="page" class="font-medium text-gray-900">
                            {{ $item['label'] }}
                        </span>
                    @endif
                </li>
            @endforeach
        </ol>
    </nav>
@endif
