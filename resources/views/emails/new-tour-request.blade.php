@component('mail::message')
# New Tour Request

A new request has been submitted on the Randot Travel website.

**Client Name:** {{ $tourRequest->name }}

**Client Email:** {{ $tourRequest->email }}

**Phone:** {{ $tourRequest->phone ?? 'Not provided' }}

**Company:** {{ $tourRequest->company_name ?? 'Not provided' }}

**Request Type:** {{ $tourRequest->typeLabel() }}

**Status:** {{ $tourRequest->statusLabel() }}

@if ($tourRequest->package)
**Selected Package:** {{ $tourRequest->package->title }}
@endif

@if ($tourRequest->destination)
**Destination:** {{ $tourRequest->destination }}
@endif

@if ($tourRequest->travelers_count)
**Travelers:** {{ $tourRequest->travelers_count }}
@endif

@if ($tourRequest->preferred_dates)
**Preferred Dates:** {{ $tourRequest->preferred_dates }}
@endif

@if ($tourRequest->budget_range)
**Budget Range:** {{ $tourRequest->budget_range }}
@endif

@if ($tourRequest->vip_desires)
**VIP Request Details:**  
{{ $tourRequest->vip_desires }}
@endif

@if ($tourRequest->message)
**Message:**  
{{ $tourRequest->message }}
@endif

@component('mail::button', ['url' => url('/admin/dashboard')])
Open Admin Dashboard
@endcomponent

Thanks,  
Randot Travel Website
@endcomponent