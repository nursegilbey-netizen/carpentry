@extends('layouts.app', ['title' => 'Process', 'description' => 'How a Gilbey Carpentry project runs: inquiry, consultation, written proposal, shop build, finishing and installation.'])
@section('content')
@include('partials.page-head', ['eyebrow' => 'Process', 'heading' => 'How a project runs', 'lead' => 'One active project at a time, so each one gets full attention from first photo to final walkthrough.'])
<div class="container-page mt-16">
    <ol class="mx-auto max-w-3xl space-y-12">
        @foreach ([
            ['Inquiry', 'Use the project planner to share photos, rough dimensions, timing and a budget range if you have one. Unknown answers are fine. You get a reference number right away.'],
            ['Fit check', 'I read every inquiry and reply with either questions, a consultation request, or an honest note if the project is outside what I build.'],
            ['Consultation and measuring', 'We meet at the house to measure, look at existing conditions and talk through materials, finishes and options.'],
            ['Drawing and written proposal', 'You receive a drawing and an itemized proposal. Revisions are tracked, and nothing is binding until you accept a written proposal.'],
            ['Deposit and scheduling', 'Once you accept and the deposit is received, the project is placed on the calendar.'],
            ['Shop build', 'Cabinets, doors, hoods and panels are built in the shop, which keeps dust and disruption in your home to a minimum.'],
            ['Finishing', 'Painting and finishing are coordinated with a finishing partner and inspected before installation.'],
            ['Installation and punch list', 'Everything is installed and scribed to your walls. We walk the work together and close out a punch list before the project is complete.'],
        ] as $i => [$h, $p])
            <li class="grid gap-4 sm:grid-cols-[5rem_1fr]">
                <span class="font-serif text-4xl text-oak">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                <div><h2 class="text-2xl">{{ $h }}</h2><p class="mt-2 text-charcoal/80">{{ $p }}</p></div>
            </li>
        @endforeach
    </ol>
</div>
@include('partials.cta')
@endsection
