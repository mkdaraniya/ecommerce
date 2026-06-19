<nav aria-label="breadcrumb" class="bg-light py-3 mb-4">
    <div class="container">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item">
                <a href="{{ route('home') }}" class="text-decoration-none">
                    <i class="fas fa-home me-1"></i>Home
                </a>
            </li>
            @isset($items)
                @foreach($items as $item)
                    @if(isset($item['url']) && !$loop->last)
                        <li class="breadcrumb-item">
                            <a href="{{ $item['url'] }}" class="text-decoration-none">{{ $item['label'] }}</a>
                        </li>
                    @else
                        <li class="breadcrumb-item active" aria-current="page">{{ $item['label'] }}</li>
                    @endif
                @endforeach
            @endisset
        </ol>
    </div>
</nav>
