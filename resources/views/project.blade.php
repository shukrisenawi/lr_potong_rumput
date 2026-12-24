<a href="{{ route('login') }}">← Semua projek</a>
<h2>{{ $project ? 'Sunting projek' : 'Projek baharu' }}</h2>
<form class="editor" method="post" enctype="multipart/form-data" action="{{ route('upload',$project?->id) }}">
    @csrf
    <div class="panel">
        <h3>Maklumat projek</h3>
        <label>Tajuk projek
            <input class="form-control" name="caption" required maxlength="100" placeholder="Contoh: Potong rumput rumah teres" value="{{ old('caption',$project?->caption) }}">
        </label>
        <label>Lokasi (pilihan)
            <input class="form-control" name="location" maxlength="120" placeholder="Nama taman atau daerah" value="{{ old('location',$project?->location) }}">
        </label>
        <label>Penerangan (pilihan)
            <textarea class="form-control" name="description" rows="5" maxlength="2000" placeholder="Ceritakan keadaan laman dan kerja yang dilakukan.">{{ old('description',$project?->description) }}</textarea>
        </label>
    </div>
    <div class="panel">
        <h3>Gambar & video</h3>
        @if($project && $project->media->isNotEmpty())
            <div class="previews">
                @foreach($project->media as $item)
                    <div>
                        @if($item->video)
                            <video controls playsinline preload="metadata" src="{{ route('media',$item->id) }}"></video>
                        @else
                            <img src="{{ route('media',$item->id) }}" alt="{{ $project->caption }}">
                        @endif
                        <label><input type="checkbox" name="discard[]" value="{{ $item->id }}"> Buang</label>
                    </div>
                @endforeach
            </div>
        @endif
        <label class="upload-box">
            <i data-icon="photo"></i>Pilih gambar atau video
            <small>JPG, PNG, WebP, MP4 atau WebM. Sehingga 10 fail sekali muat naik, 50 MB setiap fail.</small>
            <input id="media-files" type="file" name="media[]" multiple accept=".jpg,.jpeg,.png,.webp,.mp4,.webm">
        </label>
        <div class="previews" id="previews"></div>
        <label>Pautan YouTube atau Shorts
            <input class="form-control" type="url" name="youtube" placeholder="https://youtu.be/..." value="{{ old('youtube',$project?->youtube?'https://youtu.be/'.$project->youtube:'') }}">
        </label>
        <small>Anda boleh gunakan pautan YouTube sahaja tanpa muat naik fail.</small>
    </div>
    <div class="actions">
        <button class="pill">{{ $project?'Simpan Perubahan':'Terbitkan Projek' }}</button>
        <a href="{{ route('login') }}">Batal</a>
    </div>
</form>
