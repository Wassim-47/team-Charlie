<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>New Contact Message</title>
</head>
<body style="font-family: Arial, sans-serif; color: #111827;">
    <h2>New Contact Message</h2>

    <p>A visitor submitted a new contact message on Randot Travel.</p>

    <hr>

    <p><strong>Name:</strong> {{ $contactMessage->name }}</p>
    <p><strong>Email:</strong> {{ $contactMessage->email }}</p>

    @if ($contactMessage->phone)
        <p><strong>Phone:</strong> {{ $contactMessage->phone }}</p>
    @endif

    @if ($contactMessage->company_name)
        <p><strong>Company:</strong> {{ $contactMessage->company_name }}</p>
    @endif

    @if ($contactMessage->service)
        <p><strong>Service:</strong> {{ $contactMessage->service }}</p>
    @endif

    <p><strong>Message:</strong></p>
    <p>{{ $contactMessage->message }}</p>

    <hr>

    <p style="font-size: 13px; color: #6b7280;">
        Sent automatically from Randot Travel website.
    </p>
</body>
</html>