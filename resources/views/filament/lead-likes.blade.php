@php($assets = \App\Models\PortfolioAsset::with('project:id,title')->whereIn('id', $getRecord()->liked_asset_ids ?? [])->get())
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(120px,1fr));gap:10px">
    @foreach ($assets as $a)
        <figure style="margin:0">
            <img src="{{ $a->url(480) }}" alt="{{ $a->alt_text }}" loading="lazy" style="width:100%;aspect-ratio:1;object-fit:cover;border-radius:6px">
            <figcaption style="margin-top:4px;font-size:12px;color:#6b7280">{{ $a->project?->title }}</figcaption>
        </figure>
    @endforeach
</div>
