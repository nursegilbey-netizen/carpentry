@php($photos = $getRecord()->attachments)
@if ($photos->isEmpty())
    <p class="text-sm text-gray-500">No photos attached.</p>
@else
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(160px,1fr));gap:12px">
        @foreach ($photos as $p)
            <a href="{{ route('admin.attachments.show', $p) }}" target="_blank" rel="noopener" title="{{ $p->original_name }}">
                <img src="{{ route('admin.attachments.show', $p) }}" alt="Customer photo {{ $loop->iteration }}" loading="lazy"
                     style="width:100%;aspect-ratio:4/3;object-fit:cover;border-radius:6px">
            </a>
        @endforeach
    </div>
    <p class="mt-2 text-xs text-gray-500">Private. Location data was removed at upload. Never publish without written consent.</p>
@endif
