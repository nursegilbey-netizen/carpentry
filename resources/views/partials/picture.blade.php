{{-- $asset (PortfolioAsset), $sizes, optional $class, $eager --}}
<img src="{{ $asset->url(960) }}" srcset="{{ $asset->srcset() }}" sizes="{{ $sizes ?? '100vw' }}"
     alt="{{ $asset->alt_text }}" @if($asset->width) width="{{ $asset->width }}" height="{{ $asset->height }}" @endif
     loading="{{ ($eager ?? false) ? 'eager' : 'lazy' }}" decoding="async" class="{{ $class ?? '' }}">
