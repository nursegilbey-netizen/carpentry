{{-- Measuring diagrams. $type: wall | hood | cabinets | stairs --}}
@php($s = 'fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"')
@php($a = 'fill="none" stroke="#795b42" stroke-width="1.5" marker-start="url(#m-'.$type.')" marker-end="url(#m-'.$type.')"')
<svg viewBox="0 0 320 200" class="w-full max-w-md text-charcoal/70" role="img" aria-labelledby="mt-{{ $type }}">
    <title id="mt-{{ $type }}">How to measure: {{ ['wall' => 'width of the wall and floor-to-ceiling height', 'hood' => 'width of the space above the range and floor-to-ceiling height', 'cabinets' => 'total width of the cabinet run and floor-to-ceiling height', 'stairs' => 'width of the stair and height of the wall area'][$type] ?? 'width and height' }}</title>
    <defs><marker id="m-{{ $type }}" viewBox="0 0 10 10" refX="5" refY="5" markerWidth="6" markerHeight="6" orient="auto-start-reverse"><path d="M0 0L10 5L0 10z" fill="#795b42"/></marker></defs>
    <path {!! $s !!} d="M20 20h250M20 180h250"/>
    @switch($type)
        @case('hood')
            <path {!! $s !!} d="M40 110h70v70H40zM190 110h70v70h-70zM110 120h80v60h-80zM125 20h50v40l12 30H113l12-30zM113 90h74v6h-74z"/>
            <path {!! $a !!} d="M110 104h80"/><text x="150" y="117" text-anchor="middle" font-size="12" fill="#795b42">A</text>@break
        @case('cabinets')
            <path {!! $s !!} d="M30 40h230v50H30zM30 110h230v70H30zM87 40v50M145 40v50M202 40v50M87 110v70M145 110v70M202 110v70"/>
            <path {!! $a !!} d="M30 100h230"/><text x="145" y="96" text-anchor="middle" font-size="12" fill="#795b42">A</text>@break
        @case('stairs')
            <path {!! $s !!} d="M40 180h40v-30h40v-30h40v-30h40v-30h40"/>
            <path {!! $a !!} d="M60 194h200"/><text x="160" y="190" text-anchor="middle" font-size="12" fill="#795b42">A</text>@break
        @default
            <path {!! $s !!} d="M60 60h80v60H60zM170 60h80v120h-80z"/>
            <path {!! $a !!} d="M30 194h240"/><text x="150" y="190" text-anchor="middle" font-size="12" fill="#795b42">A</text>
    @endswitch
    <path {!! $a !!} d="M290 20v160"/><text x="302" y="104" font-size="12" fill="#795b42">B</text>
</svg>
