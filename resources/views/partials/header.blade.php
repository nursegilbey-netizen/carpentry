@php($nav = ['services.index' => 'Services', 'portfolio.index' => 'Portfolio', 'process' => 'Process', 'about' => 'About', 'faq' => 'FAQ'])
<header class="border-b border-forest/10 bg-linen/95">
    <div class="container-page flex items-center justify-between py-4">
        <a href="{{ route('home') }}" class="no-underline" aria-label="Gilbey Carpentry home">
            <span class="block font-serif text-2xl leading-none text-forest">Gilbey <span class="text-walnut">Carpentry</span></span>
            <span class="mt-1 block text-[11px] font-semibold uppercase tracking-[0.2em] text-charcoal/70">{{ config('gilbey.descriptor') }}</span>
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
