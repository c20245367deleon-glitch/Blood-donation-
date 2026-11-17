<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Donor</title>
    <style>
        body {
            margin: 0;
            background: #090d12;
            color: #f3f5f8;
            font-family: Arial, sans-serif;
        }
        .wrap {
            max-width: 640px;
            margin: 80px auto;
            background: #10171f;
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 16px;
            padding: 28px;
        }
        h1 { margin-top: 0; }
        label { display: block; margin: 18px 0 8px; color: #dfe6ee; }
        input, select {
            width: 100%;
            background: rgba(255,255,255,0.02);
            border: 1px solid rgba(255,255,255,0.08);
            color: white;
            padding: 12px 14px;
            border-radius: 10px;
        }
        .actions { display: flex; gap: 12px; align-items: center; margin-top: 22px; }
        .btn {
            background: #f3f4f6;
            color: #0d1117;
            border: none;
            border-radius: 10px;
            padding: 10px 14px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }
        .secondary { background: transparent; color: #fff; border: 1px solid rgba(255,255,255,0.08); }
        .error { color: #fca5a5; margin-top: 8px; }
    </style>
</head>
<body>
    <div class="wrap">
        <h1>Edit donor</h1>

        @if ($errors->any())
            <ul class="error">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <form action="{{ route('donors.update', $donor->id) }}" method="POST">
            @csrf
            @method('PUT')

            <label for="donor_name">Donor name</label>
            <input id="donor_name" type="text" name="donor_name" value="{{ old('donor_name', $donor->donor_name) }}" required>

            <label for="blood_type">Blood type</label>
            <select id="blood_type" name="blood_type" required>
                @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $type)
                    <option value="{{ $type }}" {{ old('blood_type', $donor->blood_type) === $type ? 'selected' : '' }}>{{ $type }}</option>
                @endforeach
            </select>

            <div class="actions">
                <button class="btn" type="submit">Update donor</button>
                <a class="btn secondary" href="{{ route('donors.index') }}">Back</a>
            </div>
        </form>
    </div>
</body>
</html>
