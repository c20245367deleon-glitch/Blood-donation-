<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Donation Log</title>
    <style>
        body { margin: 0; background: #090d12; color: #f3f5f8; font-family: Arial, sans-serif; }
        .wrap { max-width: 700px; margin: 80px auto; background: #10171f; border:1px solid rgba(255,255,255,.08); border-radius:16px; padding:28px; }
        h1 { margin-top:0; }
        label { display:block; margin:18px 0 8px; }
        input, select, textarea { width:100%; background: rgba(255,255,255,.02); border:1px solid rgba(255,255,255,.08); color: white; padding:12px 14px; border-radius:10px; }
        textarea { min-height: 90px; }
        .actions { display:flex; gap:12px; align-items:center; margin-top:22px; }
        .btn { background:#f3f4f6; color:#0d1117; border:none; border-radius:10px; padding:10px 14px; font-weight:600; text-decoration:none; }
        .secondary { background: transparent; color: #fff; border: 1px solid rgba(255,255,255,0.08); }
        .error { color: #fca5a5; margin-top: 8px; }
    </style>
</head>
<body>
    <div class="wrap">
        <h1>Edit donation log</h1>

        @if ($errors->any())
            <ul class="error">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <form action="{{ route('donation-logs.update', $donationLog->id) }}" method="POST">
            @csrf
            @method('PUT')

            <label for="donor_id">Donor</label>
            <select id="donor_id" name="donor_id" required>
                @foreach ($donors as $donor)
                    <option value="{{ $donor->id }}" {{ old('donor_id', $donationLog->donor_id) == $donor->id ? 'selected' : '' }}>{{ $donor->donor_name }}</option>
                @endforeach
            </select>

            <label for="donation_date">Donation date</label>
            <input id="donation_date" type="date" name="donation_date" value="{{ old('donation_date', $donationLog->donation_date) }}" required>

            <label for="amount">Amount</label>
            <input id="amount" type="number" step="0.01" name="amount" value="{{ old('amount', $donationLog->amount) }}" required>

            <label for="status">Status</label>
            <select id="status" name="status" required>
                @foreach(['Pending','Completed','Cancelled'] as $status)
                    <option value="{{ $status }}" {{ old('status', $donationLog->status) === $status ? 'selected' : '' }}>{{ $status }}</option>
                @endforeach
            </select>

            <label for="notes">Notes</label>
            <textarea id="notes" name="notes">{{ old('notes', $donationLog->notes) }}</textarea>

            <div class="actions">
                <button class="btn" type="submit">Update log</button>
                <a class="btn secondary" href="{{ route('donation-logs.index') }}">Back</a>
            </div>
        </form>
    </div>
</body>
</html>
