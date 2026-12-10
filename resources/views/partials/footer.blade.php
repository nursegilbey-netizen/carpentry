@php($b = config('gilbey'))
<footer class="mt-24 bg-forest text-linen/85">
    <div class="container-page grid gap-10 py-14 md:grid-cols-4">
        <div class="md:col-span-2">
            <img src="{{ asset(($b['footer_logo'] ?? 'wordmark') === 'full' ? 'images/brand/gilbey-logo-reversed.svg' : 'images/brand/gilbey-logo-wordmark-reversed.svg') }}" alt="Gilbey Carpentry" width="741" height="{{ ($b['footer_logo'] ?? 'wordmark') === 'full' ? 399 : 396 }}" class="h-24 w-auto" loading="lazy">
            <p class="mt-2 max-w-sm text-[15px]">{{ $b['tagline'] }}</p>
            <p class="mt-4 text-sm">{{ $b['descriptor'] }} · {{ $b['locality'] }}, {{ $b['region'] }} and Henry County</p>
        </div>
        <div>
            <p class="eyebrow !text-oak">Explore</p>
            <ul class="mt-3 space-y-1.5 text-[15px]">
                <li><a class="text-linen/85 no-underline hover:text-white" href="{{ route('services.index') }}">Services</a></li>
                <li><a class="text-linen/85 no-underline hover:text-white" href="{{ route('portfolio.index') }}">Portfolio</a></li>
                <li><a class="text-linen/85 no-underline hover:text-white" href="{{ route('process') }}">Process</a></li>
                <li><a class="text-linen/85 no-underline hover:text-white" href="{{ route('service-areas') }}">Service areas</a></li>
                <li><a class="text-linen/85 no-underline hover:text-white" href="{{ route('faq') }}">FAQ</a></li>
            </ul>
        </div>
        <div>
            <p class="eyebrow !text-oak">Contact</p>
            <ul class="mt-3 space-y-1.5 text-[15px]">
                <li><a class="text-linen/85 no-underline hover:text-white" href="{{ route('start-project') }}">Start a project</a></li>
                <li><a class="text-linen/85 no-underline hover:text-white" href="{{ route('contact') }}">Contact</a></li>
                @if ($b['email'])<li><a class="text-linen/85 hover:text-white" href="mailto:{{ $b['email'] }}">{{ $b['email'] }}</a></li>@endif
                @if ($b['phone'])<li><a class="text-linen/85 hover:text-white" href="tel:{{ preg_replace('/\D/', '', $b['phone']) }}">{{ $b['phone'] }}</a></li>@endif
            </ul>
        </div>
    </div>
    <div class="border-t border-linen/15">
        <div class="container-page flex flex-col gap-2 py-5 text-xs text-linen/60 sm:flex-row sm:justify-between">
            <p>&copy; {{ now()->year }} {{ $b['legal_name'] }}. All rights reserved.</p>
            <p><a class="text-linen/60 hover:text-white" href="{{ route('privacy') }}">Privacy</a> · <a class="text-linen/60 hover:text-white" href="{{ route('terms') }}">Terms</a></p>
        </div>
    </div>
</footer>
