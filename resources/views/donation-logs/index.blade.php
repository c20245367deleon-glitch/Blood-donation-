<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donation Logs</title>
    <style>
        :root {
            --bg: #090d12;
            --panel: #10171f;
            --muted: #a4acb6;
            --text: #f3f5f8;
            --line: rgba(255,255,255,0.08);
            --button: #f3f4f6;
            --button-text: #0d1117;
            --danger: #ef4444;
        }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, sans-serif; background: var(--bg); color: var(--text); min-height: 100vh; }
        .app-shell { display: flex; min-height: 100vh; }
        .sidebar { width: 220px; background: rgba(10, 14, 19, 0.95); border-right: 1px solid var(--line); padding: 22px 16px; }
        .brand { display: flex; align-items: center; gap: 10px; margin: 4px 0 28px; font-weight:700; }
        .brand-mark { width: 24px; height: 24px; border-radius: 50%; background: linear-gradient(135deg, #f4f4f5, #dfe3e8); display:inline-block; position:relative; }
        .brand-mark::before { content: ""; position:absolute; inset: 5px; background:#111827; border-radius: 50% 50% 45% 45%; }
        .nav { display: flex; flex-direction: column; gap: 8px; margin-top: 28px; }
        .nav-item { display: flex; align-items: center; gap:10px; padding: 10px 12px; border-radius: 10px; text-decoration:none; color: var(--muted); }
        .nav-item.active { background: rgba(255,255,255,0.06); color: var(--text); }
        .content { flex:1; padding:34px 38px 40px; }
        .topbar { display:flex; justify-content:space-between; align-items:center; margin-bottom:22px; }
        .page-title { margin:0; font-size:2.2rem; letter-spacing:-0.04em; }
        .subtitle { margin:6px 0 0; color:var(--muted); }
        .primary-btn { display:inline-flex; align-items:center; justify-content:center; background: var(--button); color: var(--button-text); border-radius: 12px; padding:0.9rem 1.3rem; text-decoration:none; font-weight:600; }
        .alert { padding: 16px 18px; background: rgba(255,255,255,0.04); border: 1px solid var(--line); border-radius: 12px; margin-bottom: 28px; }
        .panel { background: rgba(17, 24, 32, 0.9); border:1px solid var(--line); border-radius:16px; padding:22px 20px 12px; }
        table { width:100%; border-collapse:collapse; }
        th, td { padding:16px 12px; text-align:left; border-bottom:1px solid var(--line); }
        th { color: var(--muted); }
        .badge { display:inline-block; padding:6px 10px; border-radius:999px; background: rgba(255,255,255,0.08); color: var(--text); }
        .actions { display:flex; gap:8px; }
        .small-btn { border: 1px solid var(--line); background: transparent; color: var(--text); border-radius: 10px; padding: 0.5rem 0.9rem; text-decoration:none; display:inline-block; }
        .danger-btn { background: var(--danger); border-color: var(--danger); }
    </style>
</head>
<body>
    <div class="app-shell">
        <aside class="sidebar">
            <div class="brand"><span class="brand-mark"></span> <span>Laravel Starter Kit</span></div>
            <nav class="nav">
                <a class="nav-item" href="{{ route('dashboard') }}">◫ Dashboard</a>
                <a class="nav-item" href="{{ route('donors.index') }}">◌ Donors</a>
                <a class="nav-item active" href="{{ route('donation-logs.index') }}">◍ Donation Logs</a>
            </nav>
        </aside>

        <main class="content">
            <div class="topbar">
                <div>
                    <h1 class="page-title">Donation logs</h1>
                    <p class="subtitle">Track donation activity and update recent records.</p>
                </div>
                <a class="primary-btn" href="{{ route('donation-logs.create') }}">+ New log</a>
            </div>

            @if (session('success'))
                <div class="alert">{{ session('success') }}</div>
            @endif

            <section class="panel">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Donor</th>
                            <th>Donation date</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($donationLogs as $record)
                            <tr>
                                <td>{{ $record->id }}</td>
                                <td>{{ $record->donor?->donor_name ?? 'Unknown donor' }}</td>
                                <td>{{ $record->donation_date ? \Illuminate\Support\Facades\Date::parse($record->donation_date)->format('M j, Y') : 'N/A' }}</td>
                                <td>${{ number_format((float) $record->amount, 2) }}</td>
                                <td><span class="badge">{{ $record->status }}</span></td>
                                <td>
                                    <div class="actions">
                                        <a class="small-btn" href="{{ route('donation-logs.show', $record->id) }}">View</a>
                                        <a class="small-btn" href="{{ route('donation-logs.edit', $record->id) }}">Edit</a>
                                        <form action="{{ route('donation-logs.destroy', $record->id) }}" method="POST" onsubmit="return confirm('Delete this donation log?')" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="small-btn danger-btn">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="padding: 18px; color: var(--muted);">No donation logs found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                @if ($donationLogs->hasPages())
                    <div style="display:flex; justify-content:flex-start; margin-top:18px;">
                        {{ $donationLogs->links() }}
                    </div>
                @endif
            </section>
        </main>
    </div>
</body>
</html>
