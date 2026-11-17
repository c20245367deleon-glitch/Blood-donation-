<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donor Details</title>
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
        <h1>Donor details</h1>
        <p><strong>ID:</strong> {{ $donor->id }}</p>
        <p><strong>Name:</strong> {{ $donor->donor_name }}</p>
        <p><strong>Blood type:</strong> {{ $donor->blood_type }}</p>
        <p><strong>Donation logs:</strong> {{ $donor->donationLogs()->count() }}</p>

        <div style="display:flex; gap:12px; margin-top:20px;">
            <a class="btn" href="{{ route('donors.index') }}">Back to donors</a>
            <a class="btn secondary" href="{{ route('donors.edit', $donor->id) }}">Edit donor</a>
        </div>
    </div>
</body>
</html>
