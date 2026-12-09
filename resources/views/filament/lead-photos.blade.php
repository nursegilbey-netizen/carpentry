@php($photos = $getRecord()->attachments)
@if ($photos->isEmpty())
    <p class="text-sm text-gray-500">No photos attached.</p>
@else
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:14px">
        @foreach ($photos as $p)
            <figure style="margin:0">
                <a href="{{ route('admin.attachments.show', $p) }}" target="_blank" rel="noopener" title="Open full size">
                    <img src="{{ route('admin.attachments.show', $p) }}" alt="Customer photo {{ $loop->iteration }}" loading="lazy"
                         style="width:100%;aspect-ratio:4/3;object-fit:cover;border-radius:6px">
                </a>
                @if ($p->marked_up)<span style="display:inline-block;margin-top:6px;font-size:12px;font-weight:600;color:#be123c">Customer drew on this photo</span>@endif
                @if ($p->note)<figcaption style="margin-top:4px;font-size:13px">“{{ $p->note }}”</figcaption>@endif
            </figure>
        @endforeach
    </div>
    <p class="mt-4 text-xs text-gray-500">Private. Location data was removed at upload. Never publish without written consent.</p>
@endif
