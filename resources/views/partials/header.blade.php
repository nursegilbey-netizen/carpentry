@php($nav = ['services.index' => 'Services', 'portfolio.index' => 'Portfolio', 'process' => 'Process', 'about' => 'About', 'faq' => 'FAQ'])
@php($b = config('gilbey'))
@php($full = ($b['header_logo'] ?? 'wordmark') === 'full')
{{-- literal class strings so Tailwind keeps them --}}
@php($size = ['standard' => 'h-14 sm:h-[4.5rem]', 'large' => 'h-16 sm:h-24', 'xlarge' => 'h-[4.5rem] sm:h-28'][$b['header_logo_size'] ?? 'large'] ?? 'h-16 sm:h-24')
<header class="border-b border-forest/10 bg-linen/95">
    <div class="container-page flex items-center justify-between py-3">
        <div class="flex items-center gap-5">
            <a href="{{ route('home') }}" class="shrink-0 no-underline" aria-label="Gilbey Carpentry home">
                <img src="{{ asset($full ? 'images/brand/gilbey-logo.svg' : 'images/brand/gilbey-logo-wordmark.svg') }}" alt="Gilbey Carpentry" width="741" height="{{ $full ? 399 : 396 }}" class="{{ $size }} w-auto">
            </a>
            @if (($b['header_tagline'] ?? false) && filled($b['tagline'] ?? null))
                <p class="hidden max-w-[13rem] border-l border-walnut/40 pl-5 font-serif text-[15px] italic leading-snug text-walnut xl:block">{{ $b['tagline'] }}</p>
            @endif
        </div>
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
