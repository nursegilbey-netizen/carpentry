<section class="border-b border-forest/10 bg-oak-200/40">
    <div class="container-page py-14 sm:py-20">
        @isset($eyebrow)<p class="eyebrow">{{ $eyebrow }}</p>@endisset
        <h1 class="mt-2 max-w-3xl text-4xl sm:text-5xl">{{ $heading }}</h1>
        @isset($lead)<p class="mt-5 max-w-2xl text-lg text-charcoal/80">{{ $lead }}</p>@endisset
    </div>
</section>
