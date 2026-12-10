@php($nav = ['services.index' => 'Services', 'portfolio.index' => 'Portfolio', 'process' => 'Process', 'about' => 'About', 'faq' => 'FAQ'])
@php($b = config('gilbey'))
@php($full = ($b['header_logo'] ?? 'wordmark') === 'full')
{{-- literal class strings so Tailwind keeps them --}}
@php($sizes = ['standard' => 'h-14 sm:h-[4.5rem]', 'large' => 'h-16 sm:h-24', 'xl' => 'h-[4.5rem] sm:h-32', '2xl' => 'h-20 sm:h-40', '3xl' => 'h-20 sm:h-48'])
@php($size = $sizes[$b['header_logo_size'] ?? '2xl'] ?? $sizes['2xl'])
@php($sub = ['descriptor' => $b['descriptor'] ?? null, 'tagline' => $b['tagline'] ?? null][$b['header_subtext'] ?? 'descriptor'] ?? null)
<header class="border-b border-forest/10 bg-linen/95">
    <div class="container-page flex items-center justify-between py-3">
        <a href="{{ route('home') }}" class="flex shrink-0 flex-col items-center no-underline" aria-label="Gilbey Carpentry home">
            <img src="{{ asset($full ? 'images/brand/gilbey-logo.svg' : 'images/brand/gilbey-logo-wordmark.svg') }}" alt="Gilbey Carpentry" width="741" height="{{ $full ? 399 : 396 }}" class="{{ $size }} w-auto">
            @if (filled($sub))
                <span class="mt-1 block max-w-[11rem] text-center text-[9px] font-semibold uppercase leading-snug tracking-[0.16em] text-charcoal/70 sm:max-w-none sm:whitespace-nowrap sm:text-[11px]">{{ $sub }}</span>
            @endif
        </a>
        <nav aria-label="Main" class="hidden items-center gap-7 lg:flex">
            @foreach ($nav as $r => $label)
                <a href="{{ route($r) }}" @class(['text-[15px] font-medium no-underline hover:text-walnut', 'text-walnut' => request()->routeIs(str_replace('.index', '', $r).'*')]) @if(request()->routeIs($r)) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
            <a href="{{ route('start-project') }}" class="btn-primary">Start a project</a>
        </nav>
        <details class="relative lg:hidden">
            <summary class="cursor-pointer list-none rounded-sm border border-forest/30 px-3 py-2 text-sm font-semibold text-forest">Menu</summary>
            <nav aria-label="Mobile" class="absolute right-0 z-40 mt-2 flex w-60 flex-col gap-1 rounded-sm border border-forest/15 bg-linen p-3 shadow-lg">
                @foreach ($nav as $r => $label)
                    <a href="{{ route($r) }}" class="rounded-sm px-3 py-2 no-underline hover:bg-oak-200">{{ $label }}</a>
                @endforeach
                <a href="{{ route('service-areas') }}" class="rounded-sm px-3 py-2 no-underline hover:bg-oak-200">Service areas</a>
                <a href="{{ route('contact') }}" class="rounded-sm px-3 py-2 no-underline hover:bg-oak-200">Contact</a>
                <a href="{{ route('start-project') }}" class="btn-primary mt-2">Start a project</a>
            </nav>
        </details>
    </div>
</header>
