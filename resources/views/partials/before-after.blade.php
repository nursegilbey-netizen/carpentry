{{-- $pair = ['before' => PortfolioAsset, 'after' => PortfolioAsset]. Slider only for same-angle pairs. --}}
@if ($pair['before']->aligned)
<figure>
    <div class="ba aspect-[4/3] rounded-sm bg-charcoal/10" data-ba style="--pos:50%">
        <img src="{{ $pair['before']->url(1600) }}" alt="Before: {{ $pair['before']->alt_text }}" loading="lazy" decoding="async">
        <div class="ba-after">
            <img src="{{ $pair['after']->url(1600) }}" alt="After: {{ $pair['after']->alt_text }}" loading="lazy" decoding="async">
        </div>
        <input type="range" min="0" max="100" value="50" aria-label="Before and after comparison: slide to reveal more of the before or after photo">
        <span class="ba-handle" aria-hidden="true"></span>
        <span class="absolute left-3 top-3 rounded-sm bg-charcoal/75 px-2 py-1 text-xs font-semibold uppercase tracking-wider text-linen" aria-hidden="true">Before</span>
        <span class="absolute right-3 top-3 rounded-sm bg-forest/85 px-2 py-1 text-xs font-semibold uppercase tracking-wider text-linen" aria-hidden="true">After</span>
    </div>
    @if ($pair['after']->caption)<figcaption class="mt-2 text-sm text-charcoal/70">{{ $pair['after']->caption }}</figcaption>@endif
</figure>
@else
<div class="grid gap-4 sm:grid-cols-2">
    @foreach (['before' => 'Before', 'after' => 'After'] as $k => $label)
        <figure>
            <div class="relative aspect-[4/3] overflow-hidden rounded-sm bg-charcoal/10">
                @include('partials.picture', ['asset' => $pair[$k], 'sizes' => '(min-width: 640px) 50vw, 100vw', 'class' => 'h-full w-full object-cover'])
                <span class="absolute left-3 top-3 rounded-sm {{ $k === 'before' ? 'bg-charcoal/75' : 'bg-forest/85' }} px-2 py-1 text-xs font-semibold uppercase tracking-wider text-linen">{{ $label }}</span>
            </div>
            @if ($pair[$k]->caption)<figcaption class="mt-2 text-sm text-charcoal/70">{{ $pair[$k]->caption }}</figcaption>@endif
        </figure>
    @endforeach
</div>
@endif
