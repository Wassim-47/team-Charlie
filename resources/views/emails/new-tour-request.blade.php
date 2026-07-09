<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>New Tour Request</title>
</head>
<body style="font-family: Arial, sans-serif; color: #111827;">
    <h2>New Tour Request</h2>

    <p>A client submitted a new tour request on Randot Travel.</p>

    <hr>

    <h3>Client Information</h3>

    <p><strong>Name:</strong> {{ $tourRequest->name }}</p>
    <p><strong>Email:</strong> {{ $tourRequest->email }}</p>

    @if ($tourRequest->phone)
        <p><strong>Phone:</strong> {{ $tourRequest->phone }}</p>
    @endif

    @if ($tourRequest->company_name)
        <p><strong>Company:</strong> {{ $tourRequest->company_name }}</p>
    @endif

    <hr>

    <h3>Request Information</h3>

    <p><strong>Request Type:</strong> {{ $tourRequest->typeLabel() }}</p>
    <p><strong>Status:</strong> {{ $tourRequest->statusLabel() }}</p>

    @if ($tourRequest->package)
        <p><strong>Package:</strong> {{ $tourRequest->package->title }}</p>

        @if ($tourRequest->package->service)
            <p><strong>Service:</strong> {{ $tourRequest->package->service->name }}</p>
        @endif
    @else
        <p><strong>Package:</strong> Custom request</p>
    @endif

    @if ($tourRequest->destination)
        <p><strong>Destination:</strong> {{ $tourRequest->destination }}</p>
    @endif

    @if ($tourRequest->travelers_count)
        <p><strong>Travelers:</strong> {{ $tourRequest->travelers_count }}</p>
    @endif

    @if ($tourRequest->preferred_dates)
        <p><strong>Preferred Dates:</strong> {{ $tourRequest->preferred_dates }}</p>
    @endif

    @if ($tourRequest->budget_range)
        <p><strong>Budget Range:</strong> {{ $tourRequest->budget_range }}</p>
    @endif

    @if ($tourRequest->vip_desires)
        <p><strong>VIP Desires:</strong></p>
        <p>{{ $tourRequest->vip_desires }}</p>
    @endif

    @if ($tourRequest->message)
        <p><strong>Message:</strong></p>
        <p>{{ $tourRequest->message }}</p>
    @endif

    <hr>

    <p style="font-size: 13px; color: #6b7280;">
        Sent automatically from Randot Travel website.
    </p>
</body>
</html>