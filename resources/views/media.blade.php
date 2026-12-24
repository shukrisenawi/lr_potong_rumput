<div class="tiles portfolio">
@foreach($works as $entry)
    @php($cover=$entry->media->first())
    <article data-title="{{ $entry->caption }} {{ $entry->location }}">
        <button class="cover" data-open="work-{{ $entry->id }}" aria-label="Lihat {{ $entry->caption }}">
            @if(!$cover)
                <img loading="lazy" src="https://i.ytimg.com/vi/{{ $entry->youtube }}/hqdefault.jpg" alt="YouTube">
            @elseif($cover->video)
                <video muted playsinline preload="metadata" src="{{ route('media',$cover->id) }}#t=0.1"></video>
            @else
                <img loading="lazy" src="{{ route('media',$cover->id) }}" alt="{{ $entry->caption }}">
            @endif
            <i data-icon="{{ !$cover || $cover->video ? 'play':'arrow-up-right' }}"></i>
        </button>
        <div class="info">
            <h3>{{ $entry->caption }}</h3>
            @if($entry->location)<p>{{ $entry->location }}</p>@endif
            <button class="details-link" data-open="work-{{ $entry->id }}">Lihat projek · {{ $entry->media->count() + (int)(bool)$entry->youtube }} media</button>
            @if(request()->routeIs('login'))
                <div class="management">
                    <a href="{{ route('login',['edit'=>$entry->id]) }}">Sunting</a>
                    <form method="post" action="{{ route('remove',$entry->id) }}" onsubmit="return confirm('Padam projek dan semua medianya?')">
                        @csrf @method('DELETE')
                        <button class="text-danger">Padam</button>
                    </form>
                </div>
            @endif
        </div>
        <dialog id="work-{{ $entry->id }}" aria-label="{{ $entry->caption }}">
            <div class="dialog-title"><h3>{{ $entry->caption }}</h3><button data-close aria-label="Tutup"><i data-icon="close"></i></button></div>
            @if($entry->location)<strong>{{ $entry->location }}</strong>@endif
            <p class="description">{{ $entry->description }}</p>
            @if($entry->youtube)
                <a class="pill mb-3" href="https://www.youtube.com/watch?v={{ $entry->youtube }}" target="_blank" rel="noopener noreferrer"><i data-icon="play"></i>Tonton di YouTube</a>
            @endif
            @foreach($entry->media as $item)
                @if($item->video)
                    <video controls playsinline preload="none" src="{{ route('media',$item->id) }}"></video>
                @else
                    <img loading="lazy" src="{{ route('media',$item->id) }}" alt="{{ $entry->caption }} {{ $loop->iteration }}">
                @endif
            @endforeach
        </dialog>
    </article>
@endforeach
</div>
