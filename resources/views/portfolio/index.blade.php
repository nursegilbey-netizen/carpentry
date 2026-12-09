@extends('layouts.app', ['title' => 'Portfolio', 'description' => 'Cabinetry, range hoods, stairs and furniture built by Gilbey Carpentry.'])
@section('content')
@include('partials.page-head', ['eyebrow' => 'Portfolio', 'heading' => 'The work', 'lead' => 'Every project shown is real and described by its actual scope. Projects in the owner\'s own home are labeled as such.'])
<div class="container-page mt-12">
    <nav aria-label="Filter projects" class="flex flex-wrap gap-2">
        <a href="{{ route('portfolio.index') }}" @class(['rounded-full border px-4 py-1.5 text-sm font-semibold no-underline', 'border-forest bg-forest text-linen' => ! $category, 'border-forest/30 text-forest hover:border-forest' => $category]) @if(! $category) aria-current="page" @endif>All</a>
        @foreach ($categories as $c)
            <a href="{{ route('portfolio.index', ['category' => $c]) }}" @class(['rounded-full border px-4 py-1.5 text-sm font-semibold no-underline', 'border-forest bg-forest text-linen' => $category === $c, 'border-forest/30 text-forest hover:border-forest' => $category !== $c]) @if($category === $c) aria-current="page" @endif>{{ $c }}</a>
        @endforeach
    </nav>
    <div class="mt-10 grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($projects as $p)
            @php($cover = $p->cover())
            <a href="{{ route('portfolio.show', $p) }}" class="group no-underline">
                <div class="aspect-[4/3] overflow-hidden rounded-sm bg-charcoal/10">
                    @if ($cover) @include('partials.picture', ['asset' => $cover, 'sizes' => '(min-width: 1024px) 33vw, (min-width: 640px) 50vw, 100vw', 'class' => 'h-full w-full object-cover transition duration-500 group-hover:scale-[1.03]']) @endif
                </div>
                <h2 class="mt-3 text-xl group-hover:text-walnut">{{ $p->title }}</h2>
                <p class="text-sm text-charcoal/70">{{ $p->category }} · {{ $p->year }}</p>
                <p class="mt-1 text-[15px] text-charcoal/80">{{ $p->summary }}</p>
            </a>
        @empty
            <p>No projects in this category yet.</p>
        @endforelse
    </div>
</div>
@include('partials.cta')
@endsection
