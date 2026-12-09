{{-- Measuring diagram. $mode: room | piece; $fields: [key => label]; $uid unique per diagram. Letters match the inputs and sit clear of every line. --}}
@php($s = 'fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"')
@php($id = 'm-'.$uid)
@php($a = 'fill="none" stroke="#795b42" stroke-width="1.6" marker-start="url(#'.$id.')" marker-end="url(#'.$id.')"')
@php($letters = array_combine(array_keys($fields), array_slice(['A', 'B', 'C'], 0, count($fields))))
<svg viewBox="0 0 320 206" class="w-full max-w-sm text-charcoal/60" role="img" aria-labelledby="{{ $id }}-t">
    <title id="{{ $id }}-t">What to measure: {{ collect($fields)->map(fn ($l, $k) => $letters[$k].' '.$l)->implode(', ') }}</title>
    <defs><marker id="{{ $id }}" viewBox="0 0 10 10" refX="5" refY="5" markerWidth="6" markerHeight="6" orient="auto-start-reverse"><path d="M0 0L10 5L0 10z" fill="#795b42"/></marker></defs>
    @if ($mode === 'room')
        {{-- simple room box in perspective: floor, back wall, side wall --}}
        <path {!! $s !!} d="M70 40h180v100H70zM70 140l-40 30h260l-40-30M70 40l-40-25M250 40l40-25M30 15v155M290 15v155"/>
        @isset($letters['length'])<path {!! $a !!} d="M40 180h240"/><text x="160" y="201" text-anchor="middle" font-size="13" font-weight="600" fill="#795b42">{{ $letters['length'] }}</text>@endisset
        @isset($letters['width'])<path {!! $a !!} d="M18 162l44-33"/><text x="11" y="142" text-anchor="middle" font-size="13" font-weight="600" fill="#795b42">{{ $letters['width'] }}</text>@endisset
        @isset($letters['height'])<path {!! $a !!} d="M240 44v92"/><text x="228" y="94" text-anchor="middle" font-size="13" font-weight="600" fill="#795b42">{{ $letters['height'] }}</text>@endisset
    @else
        {{-- front view of the space/piece, plus a small side view for depth --}}
        <path {!! $s !!} d="M20 20h200M20 170h200"/>
        @if (isset($letters['height']))<path {!! $s !!} stroke-dasharray="5 4" d="M50 30h140v130H50z"/>@else<path {!! $s !!} stroke-dasharray="5 4" d="M50 130h140v30H50z"/>@endif
        @isset($letters['width'])<path {!! $a !!} d="M50 180h140"/><text x="120" y="201" text-anchor="middle" font-size="13" font-weight="600" fill="#795b42">{{ $letters['width'] }}</text>@endisset
        @isset($letters['height'])<path {!! $a !!} d="M36 30v130"/><text x="26" y="99" text-anchor="middle" font-size="13" font-weight="600" fill="#795b42">{{ $letters['height'] }}</text>@endisset
        @isset($letters['depth'])
            <text x="270" y="22" text-anchor="middle" font-size="10" fill="currentColor">side view</text>
            <path {!! $s !!} d="M300 30v130M300 30h-50v130h50"/>
            <path {!! $a !!} d="M250 182h50"/><text x="275" y="201" text-anchor="middle" font-size="13" font-weight="600" fill="#795b42">{{ $letters['depth'] }}</text>
        @endisset
    @endif
</svg>
