@php($R = \App\Http\Requests\StoreLeadRequest::class)
@php($planner = config('planner'))
@extends('layouts.app', ['title' => 'Start a Project', 'description' => 'Tell Gilbey Carpentry about your cabinetry, built-in, range hood or trim project. Takes about five minutes on your phone.'])
@section('content')
@include('partials.page-head', ['eyebrow' => 'Project planner', 'heading' => 'Tell me about your project', 'lead' => 'About five minutes, and it works well on a phone. Skip anything you don\'t know. You\'ll get a reference number at the end.'])
<div class="container-page mt-10">
    <form method="POST" action="{{ route('leads.store') }}" enctype="multipart/form-data" novalidate
          class="mx-auto max-w-2xl" data-planner @if($errors->any()) data-has-old="1" @endif>
        @csrf
        @if ($errors->any())
            <div role="alert" class="mb-8 rounded-sm border border-red-800/40 bg-red-50 p-4 text-[15px] text-red-900">Please check the highlighted fields. {{ $errors->has('photos.*') || $errors->has('photos') ? 'Photos must be re-attached after a correction.' : '' }}</div>
        @endif
        <div class="mb-6" aria-hidden="true"><div class="h-1.5 w-full overflow-hidden rounded-full bg-forest/10"><div class="h-full bg-walnut transition-all" data-progress-bar style="width:0"></div></div></div>
        <p class="mb-6 text-sm font-semibold text-walnut" data-progress aria-live="polite"></p>

        <div class="hidden" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

        {{-- 1. Project type --}}
        <fieldset data-step data-title="Project type">
            <legend tabindex="-1" class="mb-4 font-serif text-2xl text-forest">What are you planning?</legend>
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                @foreach ($services as $s)
                    <label class="group relative flex cursor-pointer flex-col overflow-hidden rounded-sm border border-forest/20 bg-white transition has-[:checked]:border-walnut has-[:checked]:ring-2 has-[:checked]:ring-walnut has-[:focus-visible]:ring-2 has-[:focus-visible]:ring-forest">
                        <input type="radio" name="service_id" value="{{ $s->id }}" data-slug="{{ $s->slug }}" class="sr-only" @checked(old('service_id', $preselect) == $s->id)>
                        <span class="block aspect-[4/3] overflow-hidden bg-oak-200/60">
                            @if ($s->card_image)
                                <img src="{{ asset($s->card_image.'-480.webp') }}" alt="" loading="lazy" class="h-full w-full object-cover">
                            @else
                                <span class="flex h-full items-center justify-center text-walnut">@include('planner.icon', ['name' => str_contains($s->slug, 'fireplace') ? 'bookcase' : (str_contains($s->slug, 'office') ? 'pantry' : 'house'), 'class' => 'h-16 w-20'])</span>
                            @endif
                        </span>
                        <span class="flex flex-1 items-start justify-between gap-2 p-3 text-[15px] font-semibold leading-snug text-forest">{{ $s->title }}
                            <span class="mt-0.5 hidden h-5 w-5 shrink-0 items-center justify-center rounded-full bg-walnut text-xs text-white group-has-[:checked]:flex" aria-hidden="true">✓</span></span>
                    </label>
                @endforeach
                <label class="group relative flex cursor-pointer flex-col items-center justify-center gap-2 rounded-sm border border-dashed border-forest/30 bg-white p-4 text-center transition has-[:checked]:border-walnut has-[:checked]:ring-2 has-[:checked]:ring-walnut has-[:focus-visible]:ring-2 has-[:focus-visible]:ring-forest">
                    <input type="radio" name="service_id" value="" data-slug="" class="sr-only" @checked(old('service_id', $preselect) === null && $errors->any())>
                    <span class="text-walnut">@include('planner.icon', ['name' => 'unsure'])</span>
                    <span class="text-[15px] font-semibold text-forest">Something else / not sure</span>
                </label>
            </div>
            @include('partials.err', ['f' => 'service_id'])
        </fieldset>

        {{-- 2. Guided options --}}
        <fieldset data-step data-title="Details" class="mt-12 space-y-8">
            <legend tabindex="-1" class="mb-2 font-serif text-2xl text-forest">A few details</legend>
            @foreach ($services as $s)
                @php($cfg = $planner[$s->slug] ?? null)
                @if ($cfg && $cfg['questions'])
                    <div data-options-for="{{ $s->slug }}" class="space-y-7">
                        <p class="text-sm font-semibold uppercase tracking-wider text-charcoal/60 [.is-enhanced_&]:hidden">{{ $s->title }}</p>
                        @foreach ($cfg['questions'] as $q)
                            @if (($q['type'] ?? null) === 'counts')
                                <div role="group" aria-labelledby="q-{{ $s->slug }}-{{ $q['key'] }}">
                                    <p id="q-{{ $s->slug }}-{{ $q['key'] }}" class="field-label">{{ $q['label'] }}</p>
                                    <div class="grid grid-cols-3 gap-3">
                                        @foreach ($q['fields'] as $fk => $flabel)
                                            <label class="block text-sm font-semibold text-forest">{{ $flabel }}
                                                <input type="number" name="answers[{{ $q['key'] }}][{{ $fk }}]" inputmode="numeric" min="0" max="{{ \App\Support\Planner::MAX_COUNT }}" step="1" value="{{ old("answers.{$q['key']}.{$fk}") }}" class="field mt-1">
                                            </label>
                                        @endforeach
                                    </div>
                                    @include('partials.err', ['f' => "answers.{$q['key']}"])
                                </div>
                                @continue
                            @endif
                            @php($multi = ! empty($q['multiple']))
                            @php($hasIcons = collect($q['options'])->contains(fn ($o) => isset($o['icon']) && $o['icon'] !== 'unsure'))
                            <div role="{{ $multi ? 'group' : 'radiogroup' }}" aria-labelledby="q-{{ $s->slug }}-{{ $q['key'] }}">
                                <p id="q-{{ $s->slug }}-{{ $q['key'] }}" class="field-label">{{ $q['label'] }}</p>
                                <div @class(['grid gap-2', 'grid-cols-2 sm:grid-cols-4' => $hasIcons, 'grid-cols-2 sm:grid-cols-3' => ! $hasIcons])>
                                    @foreach ($q['options'] as $val => $opt)
                                        @php($name = $multi ? "answers[{$q['key']}][]" : "answers[{$q['key']}]")
                                        @php($old = old("answers.{$q['key']}"))
                                        <label class="flex cursor-pointer flex-col items-center gap-1.5 rounded-sm border border-charcoal/20 bg-white px-2 py-3 text-center text-sm font-medium transition has-[:checked]:border-walnut has-[:checked]:bg-oak-200/50 has-[:checked]:ring-2 has-[:checked]:ring-walnut has-[:focus-visible]:ring-2 has-[:focus-visible]:ring-forest">
                                            <input type="{{ $multi ? 'checkbox' : 'radio' }}" name="{{ $name }}" value="{{ $val }}" class="sr-only"
                                                @checked($multi ? in_array($val, (array) $old, true) : $old === (string) $val)>
                                            @if ($hasIcons || ($opt['icon'] ?? null) === 'unsure')
                                                @if (isset($opt['icon']))<span class="text-forest">@include('planner.icon', ['name' => $opt['icon']])</span>@endif
                                            @endif
                                            <span>{{ $opt['label'] }}</span>
                                        </label>
                                    @endforeach
                                </div>
                                @include('partials.err', ['f' => "answers.{$q['key']}"])
                            </div>
                        @endforeach
                    </div>
                @endif
            @endforeach
            <div>
                <label for="description" class="field-label">Tell me about it in your own words <span class="font-normal text-charcoal/60">(required)</span></label>
                <textarea id="description" name="description" rows="5" required minlength="20" maxlength="4000" class="field" aria-describedby="description-help @error('description') description-error @enderror">{{ old('description') }}</textarea>
                <p id="description-help" class="field-help">Which room, what you'd like to change, and anything you already know you like.</p>
                @include('partials.err', ['f' => 'description'])
            </div>
        </fieldset>

        {{-- 3. Size and location --}}
        <fieldset data-step data-title="Size and location" class="mt-12 space-y-6">
            <legend tabindex="-1" class="mb-2 font-serif text-2xl text-forest">Size and location</legend>
            @php($measureSlugs = $services->pluck('slug')->push(''))
            <div class="rounded-sm border border-forest/15 bg-white p-4" data-measure-block>
                <p class="field-label">Rough measurements</p>
                <p class="field-help !mt-0 mb-3">A tape measure is plenty. Skip any you don't know.</p>
                @php($oldSlug = old('service_id') ? $services->firstWhere('id', old('service_id'))?->slug : null)
                @foreach ($measureSlugs as $slug)
                    @php($measure = \App\Support\Planner::measureFor($slug ?: null))
                    <div data-measure-for="{{ $slug }}" class="space-y-6" @if($slug !== (string) ($services->firstWhere('id', old('service_id', $preselect))?->slug ?? '')) hidden @endif>
                        @foreach ($measure['parts'] as $p => $cfg)
                            <div data-measure-part @class(['border-t border-forest/10 pt-5' => $p > 0])>
                                @if (count($measure['parts']) > 1)<p class="mb-1 font-semibold text-forest">{{ $cfg['item'] }}{{ $cfg['multiple'] && ! str_ends_with($cfg['item'], 's') ? 's' : '' }}</p>@endif
                                <p class="mb-2 text-sm text-charcoal/70">{{ $cfg['intro'] ?? ($cfg['mode'] === 'room' ? 'Measure the room along the floor, and the ceiling height.' : 'Measure the space where it will go.') }}</p>
                                @include('planner.measure', ['mode' => $cfg['mode'], 'fields' => $cfg['fields'], 'uid' => ($slug ?: 'other').'-'.$p])
                                <div class="mt-3 space-y-3" data-measure-items data-max="{{ $cfg['max'] }}">
                                    @foreach (($oldSlug !== null && $slug === $oldSlug ? array_values((array) old("m.{$slug}.{$p}", [[]])) : [[]]) ?: [[]] as $i => $oldItem)
                                        @include('planner.measure-item', ['cfg' => $cfg, 'p' => $p, 'i' => $i, 'old' => $oldItem, 'key' => $slug ?: 'other'])
                                    @endforeach
                                </div>
                                @if ($cfg['multiple'])
                                    <template data-measure-template>@include('planner.measure-item', ['cfg' => $cfg, 'p' => $p, 'i' => '__I__', 'old' => [], 'key' => $slug ?: 'other'])</template>
                                    <button type="button" class="btn-outline mt-3 !px-3 !py-2 !text-sm" data-add-item hidden>+ {{ $cfg['add_label'] ?? 'Add another' }}</button>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endforeach
                @foreach (['ft', 'in'] as $u)@foreach ($errors->get("m.*.*.*.*.{$u}") as $msgs)<p class="field-error">{{ $msgs[0] }}</p>@break @endforeach @endforeach
                <label class="mt-4 flex items-center gap-3 text-[15px]"><input type="checkbox" name="measure_unsure" value="1" data-measure-unsure @checked(old('measure_unsure'))> I'm not sure yet. Measurements can be taken at the consultation.</label>
            </div>
            <div class="grid gap-6 sm:grid-cols-2">
                <div>
                    <label for="zip" class="field-label">Project ZIP code <span class="font-normal text-charcoal/60">(required)</span></label>
                    <input id="zip" name="zip" inputmode="numeric" pattern="\d{5}" maxlength="5" required autocomplete="postal-code" value="{{ old('zip') }}" class="field">
                    @include('partials.err', ['f' => 'zip'])
                </div>
                <div>
                    <label for="city" class="field-label">City</label>
                    <input id="city" name="city" maxlength="80" autocomplete="address-level2" value="{{ old('city') }}" class="field">
                </div>
            </div>
            <div class="grid gap-6 sm:grid-cols-2">
                <div>
                    <label for="desired_finish" class="field-label">Finish or color you're picturing</label>
                    <input id="desired_finish" name="desired_finish" maxlength="120" value="{{ old('desired_finish') }}" class="field" placeholder="e.g. white like the trim">
                </div>
                <div>
                    <label for="existing_conditions" class="field-label">Anything about the space I should know?</label>
                    <input id="existing_conditions" name="existing_conditions" maxlength="500" value="{{ old('existing_conditions') }}" class="field" placeholder="e.g. uneven floor, outlet in the way">
                </div>
            </div>
        </fieldset>

        {{-- 4. Photos and inspiration --}}
        <fieldset data-step data-title="Photos" class="mt-12 space-y-8">
            <legend tabindex="-1" class="mb-2 font-serif text-2xl text-forest">Photos</legend>
            <div>
                <label for="photos" class="field-label">Photos of the space</label>
                @foreach ($services as $s)
                    @if (! empty($planner[$s->slug]['photo_tip']))
                        <p class="mb-2 rounded-sm bg-oak-200/40 px-3 py-2 text-[15px] text-forest" data-tip-for="{{ $s->slug }}" @if($s->slug !== ($services->firstWhere('id', old('service_id', $preselect))?->slug)) hidden @endif><span class="font-semibold">Most helpful:</span> {{ $planner[$s->slug]['photo_tip'] }}</p>
                    @endif
                @endforeach
                <p id="photos-help" class="field-help !mt-0 mb-3">Up to {{ config('gilbey.upload.max_files') }} photos. After adding one, you can draw on it to point things out and add a note. Photos stay private, location data is removed, and they're never published.</p>
                <input id="photos" name="photos[]" type="file" multiple accept="image/jpeg,image/png,image/webp" data-max="{{ config('gilbey.upload.max_files') }}" class="field file:mr-3 file:rounded-sm file:border-0 file:bg-forest file:px-3 file:py-1.5 file:text-linen" aria-describedby="photos-help">
                <p class="field-help" data-photo-list aria-live="polite"></p>
                <ul class="mt-4 space-y-4" data-photo-items></ul>
                @include('partials.err', ['f' => 'photos'])
                @foreach ($errors->get('photos.*') as $msgs)<p class="field-error">{{ $msgs[0] }}</p>@endforeach
            </div>
            @if ($inspiration->isNotEmpty())
                <div role="group" aria-labelledby="like-label">
                    <p class="field-label" id="like-label">Any of these feel right? <span class="font-normal text-charcoal/60">(optional, tap any)</span></p>
                    <div class="mt-2 grid grid-cols-3 gap-2 sm:grid-cols-4">
                        @foreach ($inspiration as $a)
                            <label class="group relative block cursor-pointer overflow-hidden rounded-sm ring-offset-2 has-[:checked]:ring-4 has-[:checked]:ring-walnut has-[:focus-visible]:ring-2 has-[:focus-visible]:ring-forest">
                                <input type="checkbox" name="liked_asset_ids[]" value="{{ $a->id }}" class="sr-only" @checked(in_array($a->id, (array) old('liked_asset_ids')))>
                                <img src="{{ $a->url(480) }}" alt="{{ $a->alt_text }}" loading="lazy" class="aspect-square w-full object-cover transition group-has-[:checked]:opacity-90">
                                <span class="absolute right-1.5 top-1.5 hidden h-6 w-6 items-center justify-center rounded-full bg-walnut text-sm text-white shadow group-has-[:checked]:flex" aria-hidden="true">♥</span>
                            </label>
                        @endforeach
                    </div>
                    @include('partials.err', ['f' => 'liked_asset_ids'])
                </div>
            @endif
        </fieldset>

        {{-- 5. Budget and timing --}}
        <fieldset data-step data-title="Budget and timing" class="mt-12 space-y-6">
            <legend tabindex="-1" class="mb-2 font-serif text-2xl text-forest">Budget and timing</legend>
            <div role="radiogroup" aria-labelledby="budget-label">
                <p class="field-label" id="budget-label">Budget range</p>
                <div class="grid gap-2 sm:grid-cols-2">
                    @foreach ($R::BUDGETS as $k => $label)
                        <label class="flex cursor-pointer items-center gap-3 rounded-sm border border-charcoal/20 bg-white px-3 py-3 has-[:checked]:border-walnut has-[:checked]:ring-2 has-[:checked]:ring-walnut"><input type="radio" name="budget_band" value="{{ $k }}" @checked(old('budget_band') === $k)> {{ $label }}</label>
                    @endforeach
                </div>
            </div>
            <div role="radiogroup" aria-labelledby="timing-label">
                <p class="field-label" id="timing-label">When would you like this done?</p>
                <div class="grid gap-2 sm:grid-cols-2">
                    @foreach ($R::TIMINGS as $k => $label)
                        <label class="flex cursor-pointer items-center gap-3 rounded-sm border border-charcoal/20 bg-white px-3 py-3 has-[:checked]:border-walnut has-[:checked]:ring-2 has-[:checked]:ring-walnut"><input type="radio" name="timing" value="{{ $k }}" @checked(old('timing') === $k)> {{ $label }}</label>
                    @endforeach
                </div>
            </div>
        </fieldset>

        {{-- 6. Contact --}}
        <fieldset data-step data-title="Contact" class="mt-12 space-y-6">
            <legend tabindex="-1" class="mb-2 font-serif text-2xl text-forest">How to reach you</legend>
            <div>
                <label for="name" class="field-label">Name <span class="font-normal text-charcoal/60">(required)</span></label>
                <input id="name" name="name" required maxlength="120" autocomplete="name" value="{{ old('name') }}" class="field">
                @include('partials.err', ['f' => 'name'])
            </div>
            <div class="grid gap-6 sm:grid-cols-2">
                <div>
                    <label for="email" class="field-label">Email <span class="font-normal text-charcoal/60">(required)</span></label>
                    <input id="email" name="email" type="email" required maxlength="190" autocomplete="email" value="{{ old('email') }}" class="field">
                    @include('partials.err', ['f' => 'email'])
                </div>
                <div>
                    <label for="phone" class="field-label">Phone</label>
                    <input id="phone" name="phone" type="tel" maxlength="20" autocomplete="tel" value="{{ old('phone') }}" class="field">
                    @include('partials.err', ['f' => 'phone'])
                </div>
            </div>
            <div>
                <label for="preferred_channel" class="field-label">Preferred way to reply</label>
                <select id="preferred_channel" name="preferred_channel" class="field">
                    @foreach ($R::CHANNELS as $k => $label)<option value="{{ $k }}" @selected(old('preferred_channel', 'email') === $k)>{{ $label }}</option>@endforeach
                </select>
                @include('partials.err', ['f' => 'preferred_channel'])
            </div>
            <div class="space-y-3 rounded-sm bg-oak-200/40 p-4 text-[15px]">
                <label class="flex items-start gap-3"><input type="checkbox" name="transactional_consent" value="1" required class="mt-1.5" @checked(old('transactional_consent'))>
                    <span>Gilbey Carpentry may contact me about this inquiry by my preferred method. <span class="text-charcoal/60">(required)</span></span></label>
                @include('partials.err', ['f' => 'transactional_consent'])
                <label class="flex items-start gap-3"><input type="checkbox" name="marketing_consent" value="1" class="mt-1.5" @checked(old('marketing_consent'))>
                    <span>Optional: send me occasional emails about new work. Unsubscribe any time.</span></label>
                <p class="text-sm text-charcoal/70">See the <a href="{{ route('privacy') }}" class="text-walnut">privacy notice</a> for how your information is used.</p>
            </div>
        </fieldset>

        <div class="sticky bottom-0 z-10 -mx-5 mt-10 flex items-center justify-between gap-4 border-t border-forest/15 bg-linen/95 px-5 py-4 backdrop-blur sm:static sm:mx-0 sm:bg-transparent sm:px-0">
            <button type="button" class="btn-outline" data-back hidden>Back</button>
            <span></span>
            <button type="button" class="btn-primary" data-next hidden>Continue</button>
            <button type="submit" class="btn-primary" data-submit>Send inquiry</button>
        </div>
    </form>
</div>

{{-- Photo markup editor (enhancement only) --}}
<dialog data-markup class="m-auto w-[min(96vw,900px)] rounded-sm p-0 backdrop:bg-charcoal/70">
    <div class="flex items-center justify-between gap-3 border-b border-forest/15 px-4 py-3">
        <p class="font-serif text-xl text-forest">Draw on your photo</p>
        <button type="button" class="text-sm font-semibold text-charcoal/70" data-markup-cancel>Cancel</button>
    </div>
    <div class="bg-charcoal/90 p-2"><canvas data-markup-canvas class="mx-auto block max-h-[65vh] max-w-full touch-none rounded-sm"></canvas></div>
    <div class="flex flex-wrap items-center gap-2 px-4 py-3">
        <span class="text-sm text-charcoal/70">Circle or point at anything I should see.</span>
        <span class="flex-1"></span>
        <button type="button" class="btn-outline !px-3 !py-2" data-markup-undo>Undo</button>
        <button type="button" class="btn-outline !px-3 !py-2" data-markup-clear>Clear</button>
        <button type="button" class="btn-primary !px-4 !py-2" data-markup-done>Done</button>
    </div>
</dialog>
<template data-photo-template>
    <li class="flex gap-3 rounded-sm border border-forest/15 bg-white p-3">
        <img alt="" class="h-24 w-24 shrink-0 rounded-sm object-cover" data-thumb>
        <div class="flex min-w-0 flex-1 flex-col gap-2">
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" class="btn-outline !px-3 !py-1.5 !text-sm" data-markup-open>Draw on photo</button>
                <button type="button" class="text-sm font-semibold text-red-800" data-remove>Remove</button>
                <span class="text-xs font-semibold text-walnut" data-marked-badge hidden>Marked up</span>
            </div>
            <label class="sr-only" data-note-label>Note for this photo</label>
            <input type="text" maxlength="500" class="field !py-2 !text-[15px]" placeholder="Note for this photo (optional)" data-note>
            <input type="hidden" value="0" data-marked>
        </div>
    </li>
</template>
@endsection
