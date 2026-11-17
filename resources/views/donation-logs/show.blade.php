<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donation Log Details</title>
    <style>
        body { margin: 0; background: #090d12; color: #f3f5f8; font-family: Arial, sans-serif; }
        .wrap { max-width:700px; margin:80px auto; background:#10171f; border:1px solid rgba(255,255,255,0.08); border-radius:16px; padding:28px; }
        h1 { margin-top:0; }
        p { color:#dfe6ee; }
        .btn { display:inline-block; background:#f3f4f6; color:#0d1117; border-radius:10px; padding:10px 14px; font-weight:600; text-decoration:none; }
        .secondary { background:transparent; color:white; border:1px solid rgba(255,255,255,0.08); }
    </style>
</head>
<body>
    <div class="wrap">
        <h1>Donation log details</h1>
        <p><strong>ID:</strong> {{ $donationLog->id }}</p>
        <p><strong>Donor:</strong> {{ $donationLog->donor?->donor_name ?? 'Unknown donor' }}</p>
        <p><strong>Donation date:</strong> {{ $donationLog->donation_date ?? 'N/A' }}</p>
        <p><strong>Amount:</strong> ${{ number_format((float) $donationLog->amount, 2) }}</p>
        <p><strong>Status:</strong> {{ $donationLog->status }}</p>
        <p><strong>Notes:</strong> {{ $donationLog->notes ?? 'No notes' }}</p>

        <div style="display:flex; gap:12px; margin-top:20px;">
            <a class="btn" href="{{ route('donation-logs.index') }}">Back to logs</a>
            <a class="btn secondary" href="{{ route('donation-logs.edit', $donationLog->id) }}">Edit log</a>
        </div>
    </div>
</body>
</html>
