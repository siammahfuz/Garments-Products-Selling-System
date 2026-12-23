<nav aria-label="breadcrumb" class="py-3 border-bottom border-line">
    <div class="container">
        <ol class="breadcrumb mb-0 small" style="font-size:11px;letter-spacing:.06em;">
            @foreach($breadcrumb ?? [] as $crumb)
                @if(!$loop->last && isset($crumb['url']))
                    <li class="breadcrumb-item"><a href="{{ $crumb['url'] }}" class="text-muted-aa">{{ $crumb['label'] }}</a></li>
                @else
                    <li class="breadcrumb-item active text-dark" aria-current="page">{{ $crumb['label'] }}</li>
                @endif
            @endforeach
        </ol>
    </div>
</nav>
