<x-mail::message>
# New inquiry {{ $lead->reference_no }}

**Service:** {{ $lead->service?->title ?? 'Not specified' }}<br>
**Location:** {{ $lead->city ? $lead->city.', ' : '' }}{{ $lead->zip }}<br>
**Budget:** {{ \App\Http\Requests\StoreLeadRequest::BUDGETS[$lead->budget_band] ?? 'Not given' }}<br>
**Timing:** {{ \App\Http\Requests\StoreLeadRequest::TIMINGS[$lead->timing] ?? 'Not given' }}<br>
**Photos:** {{ $lead->attachments()->count() }}{{ $lead->attachments()->where('marked_up', true)->exists() ? ' (some marked up)' : '' }}<br>
@if ($m = \App\Support\Planner::describeMeasurements($lead->measurements))**Measurements:** {{ $m }}<br>@endif
@if (! empty($lead->liked_asset_ids))**Liked portfolio photos:** {{ count($lead->liked_asset_ids) }}<br>@endif
**Prefers:** {{ \App\Http\Requests\StoreLeadRequest::CHANNELS[$lead->contact->preferred_channel] ?? $lead->contact->preferred_channel }}

@foreach (\App\Support\Planner::describe($lead->service, $lead->answers) as $q => $a)
- {{ $q }}: {{ $a }}
@endforeach

**Description**

{{ $lead->description }}

Contact details and photos are in the admin. They are not included in this email.
</x-mail::message>
