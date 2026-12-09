<x-mail::message>
# New inquiry {{ $lead->reference_no }}

**Service:** {{ $lead->service?->title ?? 'Not specified' }}<br>
**Location:** {{ $lead->city ? $lead->city.', ' : '' }}{{ $lead->zip }}<br>
**Budget:** {{ \App\Http\Requests\StoreLeadRequest::BUDGETS[$lead->budget_band] ?? 'Not given' }}<br>
**Timing:** {{ \App\Http\Requests\StoreLeadRequest::TIMINGS[$lead->timing] ?? 'Not given' }}<br>
**Photos:** {{ $lead->attachments()->count() }}<br>
**Prefers:** {{ \App\Http\Requests\StoreLeadRequest::CHANNELS[$lead->contact->preferred_channel] ?? $lead->contact->preferred_channel }}

**Description**

{{ $lead->description }}

Contact details and photos are in the admin. They are not included in this email.
</x-mail::message>
