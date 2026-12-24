<div class="tiles">
@foreach($works as $work)
    <figure>
        @if($work->video)
            <video controls playsinline preload="metadata" src="{{ route('media',$work->id) }}"></video>
        @else
            <a href="{{ route('media',$work->id) }}"><img loading="lazy" src="{{ route('media',$work->id) }}" alt="{{ $work->caption }}"></a>
        @endif
        <figcaption>{{ $work->caption }}</figcaption>
        @if(request()->routeIs('login'))
            <form method="post" action="{{ route('remove',$work->id) }}" onsubmit="return confirm('Padam media ini?')">@csrf @method('DELETE')
                <button class="btn btn-outline-danger">Padam</button>
            </form>
        @endif
    </figure>
@endforeach
</div>
