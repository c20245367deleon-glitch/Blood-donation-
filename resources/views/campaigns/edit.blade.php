<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Campaign</title>
    <style>
        body { margin: 0; background: #090d12; color: #f3f5f8; font-family: Arial, sans-serif; }
        .wrap { max-width: 700px; margin: 80px auto; background: #10171f; border: 1px solid rgba(255,255,255,0.08); border-radius: 16px; padding: 28px; }
        h1 { margin-top: 0; }
        label { display: block; margin-top: 18px; margin-bottom: 8px; }
        input, select, textarea { width: 100%; background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.08); color: white; padding: 12px 14px; border-radius: 10px; }
        textarea { min-height: 90px; }
        .actions { display: flex; gap: 12px; margin-top: 24px; }
        .btn { background: #f3f4f6; color: #0d1117; border: none; border-radius: 10px; padding: 10px 16px; font-weight: 700; text-decoration: none; }
        .secondary { background: transparent; color: white; border: 1px solid rgba(255,255,255,0.08); }
        .error { color: #fca5a5; }
    </style>
</head>
<body>
    <div class="wrap">
        <h1>Edit campaign</h1>

        @if ($errors->any())
            <ul class="error">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <form action="{{ route('campaigns.update', $campaign->id) }}" method="POST">
            @csrf
            @method('PUT')

            <label for="campaign_name">Campaign name</label>
            <input id="campaign_name" type="text" name="campaign_name" value="{{ old('campaign_name', $campaign->campaign_name) }}" required>

            <label for="campaign_location">Location</label>
            <input id="campaign_location" type="text" name="campaign_location" value="{{ old('campaign_location', $campaign->campaign_location) }}">

            <label for="drive_date">Drive date</label>
            <input id="drive_date" type="date" name="drive_date" value="{{ old('drive_date', $campaign->drive_date?->format('Y-m-d')) }}">

            <label for="status">Status</label>
            <select id="status" name="status">
                @foreach(['Planned','Active','Completed','Cancelled'] as $status)
                    <option value="{{ $status }}" {{ old('status', $campaign->status) === $status ? 'selected' : '' }}>{{ $status }}</option>
                @endforeach
            </select>

            <label for="notes">Notes</label>
            <textarea id="notes" name="notes">{{ old('notes', $campaign->notes) }}</textarea>

            <div class="actions">
                <button class="btn" type="submit">Update campaign</button>
                <a class="btn secondary" href="{{ route('campaigns.index') }}">Back</a>
            </div>
        </form>
    </div>
</body>
</html>
