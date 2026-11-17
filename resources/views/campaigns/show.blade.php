<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campaign Details</title>
    <style>
        body { margin: 0; background: #090d12; color: #f3f5f8; font-family: Arial, sans-serif; }
        .wrap { max-width: 800px; margin: 80px auto; background: #10171f; border: 1px solid rgba(255,255,255,0.08); border-radius: 16px; padding: 28px; }
        .row { display: flex; justify-content: space-between; gap: 12px; padding: 16px 0; border-bottom: 1px solid rgba(255,255,255,0.08); }
        .label { color: #9aa7b5; }
        .value { font-weight: 700; }
        .btn { display: inline-block; margin-top: 24px; background: #f3f4f6; color: #0d1117; border-radius: 10px; padding: 10px 16px; font-weight: 700; text-decoration: none; }
    </style>
</head>
<body>
    <div class="wrap">
        <h1>Campaign details</h1>

        <div class="row"><div class="label">ID</div><div class="value">{{ $campaign->id }}</div></div>
        <div class="row"><div class="label">Campaign name</div><div class="value">{{ $campaign->campaign_name }}</div></div>
        <div class="row"><div class="label">Location</div><div class="value">{{ $campaign->campaign_location ?? 'N/A' }}</div></div>
        <div class="row"><div class="label">Drive date</div><div class="value">{{ $campaign->drive_date ? $campaign->drive_date->format('M j, Y') : 'N/A' }}</div></div>
        <div class="row"><div class="label">Status</div><div class="value">{{ $campaign->status }}</div></div>
        <div class="row"><div class="label">Notes</div><div class="value">{{ $campaign->notes ?? 'N/A' }}</div></div>

        <a class="btn" href="{{ route('campaigns.index') }}">Back to campaigns</a>
    </div>
</body>
</html>
