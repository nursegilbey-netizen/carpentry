@php($R = \App\Http\Requests\StoreLeadRequest::class)
@extends('layouts.app', ['title' => 'Start a Project', 'description' => 'Tell Gilbey Carpentry about your cabinetry, built-in, range hood or trim project. Takes about five minutes.'])
@section('content')
@include('partials.page-head', ['eyebrow' => 'Project planner', 'heading' => 'Tell me about your project', 'lead' => 'About five minutes. Unknown answers are fine; leave them blank. You will get a reference number when you finish.'])
<div class="container-page mt-12">
    <form method="POST" action="{{ route('leads.store') }}" enctype="multipart/form-data" novalidate
          class="mx-auto max-w-2xl" data-planner @if($errors->any()) data-has-old="1" @endif>
        @csrf
        @if ($errors->any())
            <div role="alert" class="mb-8 rounded-sm border border-red-800/40 bg-red-50 p-4 text-[15px] text-red-900">Please check the highlighted fields. {{ $errors->has('photos.*') || $errors->has('photos') ? 'Photos must be re-attached after a correction.' : '' }}</div>
        @endif
        <p class="mb-6 text-sm font-semibold text-walnut" data-progress aria-live="polite"></p>

        {{-- Honeypot: hidden from people, tempting to bots --}}
        <div class="hidden" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

        <fieldset data-step data-title="Project" class="space-y-6">
            <legend tabindex="-1" class="mb-2 font-serif text-2xl text-forest">The project</legend>
            <div>
                <label for="service_id" class="field-label">What kind of project?</label>
                <select id="service_id" name="service_id" class="field">
                    <option value="">Not sure / something else</option>
                    @foreach ($services as $s)<option value="{{ $s->id }}" @selected(old('service_id', $preselect) == $s->id)>{{ $s->title }}</option>@endforeach
                </select>
                @include('partials.err', ['f' => 'service_id'])
            </div>
            <div>
                <label for="description" class="field-label">Describe what you have in mind <span class="font-normal text-charcoal/60">(required)</span></label>
                <textarea id="description" name="description" rows="6" required minlength="20" maxlength="4000" class="field" aria-describedby="description-help @error('description') description-error @enderror">{{ old('description') }}</textarea>
                <p id="description-help" class="field-help">What room, what you want to change, and anything you already know you like.</p>
                @include('partials.err', ['f' => 'description'])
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
        </fieldset>

        <fieldset data-step data-title="Details" class="mt-10 space-y-6">
            <legend tabindex="-1" class="mb-2 font-serif text-2xl text-forest">Details and photos</legend>
            <div>
                <label for="dimensions" class="field-label">Rough dimensions</label>
                <input id="dimensions" name="dimensions" maxlength="500" value="{{ old('dimensions') }}" class="field" placeholder="e.g. wall is about 12 ft wide, 8 ft ceiling">
                <p class="field-help">Optional. Estimates are fine.</p>
            </div>
            <div>
                <label for="desired_finish" class="field-label">Finish you're picturing</label>
                <input id="desired_finish" name="desired_finish" maxlength="120" value="{{ old('desired_finish') }}" class="field" placeholder="e.g. painted white, stained oak, not sure">
            </div>
            <div>
                <label for="existing_conditions" class="field-label">Anything about the space I should know?</label>
                <input id="existing_conditions" name="existing_conditions" maxlength="500" value="{{ old('existing_conditions') }}" class="field" placeholder="e.g. keeping existing cabinets, uneven floor, outlet in the way">
            </div>
            <div>
                <label for="photos" class="field-label">Photos of the space</label>
                <input id="photos" name="photos[]" type="file" multiple accept="image/jpeg,image/png,image/webp" data-max="{{ config('gilbey.upload.max_files') }}" class="field file:mr-3 file:rounded-sm file:border-0 file:bg-forest file:px-3 file:py-1.5 file:text-linen" aria-describedby="photos-help">
                <p id="photos-help" class="field-help">Up to {{ config('gilbey.upload.max_files') }} photos, JPG, PNG or WebP, 10 MB each. Photos are kept private, location data is removed, and they are never published.</p>
                <p class="field-help" data-photo-list aria-live="polite"></p>
                @include('partials.err', ['f' => 'photos'])
                @foreach ($errors->get('photos.*') as $msgs)<p class="field-error">{{ $msgs[0] }}</p>@endforeach
            </div>
        </fieldset>

        <fieldset data-step data-title="Budget and timing" class="mt-10 space-y-6">
            <legend tabindex="-1" class="mb-2 font-serif text-2xl text-forest">Budget and timing</legend>
            <div>
                <p class="field-label" id="budget-label">Budget range</p>
                <div class="grid gap-2 sm:grid-cols-2" role="radiogroup" aria-labelledby="budget-label">
                    @foreach ($R::BUDGETS as $k => $label)
                        <label class="flex items-center gap-3 rounded-sm border border-charcoal/20 bg-white px-3 py-2.5"><input type="radio" name="budget_band" value="{{ $k }}" @checked(old('budget_band') === $k)> {{ $label }}</label>
                    @endforeach
                </div>
            </div>
            <div>
                <p class="field-label" id="timing-label">When would you like this done?</p>
                <div class="grid gap-2 sm:grid-cols-2" role="radiogroup" aria-labelledby="timing-label">
                    @foreach ($R::TIMINGS as $k => $label)
                        <label class="flex items-center gap-3 rounded-sm border border-charcoal/20 bg-white px-3 py-2.5"><input type="radio" name="timing" value="{{ $k }}" @checked(old('timing') === $k)> {{ $label }}</label>
                    @endforeach
                </div>
            </div>
        </fieldset>

        <fieldset data-step data-title="Contact" class="mt-10 space-y-6">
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

        <div class="mt-10 flex items-center justify-between gap-4 border-t border-forest/15 pt-6">
            <button type="button" class="btn-outline" data-back hidden>Back</button>
            <span></span>
            <button type="button" class="btn-primary" data-next hidden>Continue</button>
            <button type="submit" class="btn-primary" data-submit>Send inquiry</button>
        </div>
    </form>
</div>
@endsection
