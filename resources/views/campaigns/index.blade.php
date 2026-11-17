<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campaigns</title>
    <style>
        :root {
            --bg: #0c1117;
            --sidebar: #0d1218;
            --panel: rgba(17,24,32,0.82);
            --panel-soft: rgba(255,255,255,0.02);
            --muted: #9da7b4;
            --text: #f3f5f6;
            --line: rgba(255,255,255,0.08);
            --button: #f5f5f5;
            --button-text: #111827;
            --danger: #ef4444;
            --danger-strong: #dc2626;
            --success: #22c55e;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
            font-family: Arial, sans-serif;
            min-height: 100vh;
        }
        .shell { display: flex; min-height: 100vh; }
        .sidebar { width: 220px; background: var(--sidebar); border-right: 1px solid var(--line); padding: 16px; }
        .brand { display: flex; align-items: center; gap: 10px; padding: 10px 6px 20px; font-weight: 700; font-size: 1.1rem; }
        .brand-mark { width: 24px; height: 24px; border-radius: 8px; display: inline-flex; background: linear-gradient(135deg,#f9fafb,#d1d5db); position: relative; }
        .brand-mark::before { content: ''; position: absolute; inset: 5px; background: #111827; border-radius: 6px; }
        .nav { display: flex; flex-direction: column; gap: 8px; margin-top: 18px; }
        .nav-item { display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 10px; color: var(--muted); text-decoration: none; font-weight: 500; }
        .nav-item.active { background: rgba(255,255,255,0.06); color: var(--text); }
        .content { flex: 1; padding: 28px 32px 32px; }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; }
        h1 { margin: 0; font-size: 2.5rem; font-weight: 700; letter-spacing: -0.05em; }
        .subtitle { margin: 8px 0 0; color: var(--muted); font-size: 1.1rem; }
        .primary-btn {
            display: inline-flex; align-items: center; justify-content: center;
            background: var(--button); color: var(--button-text); border-radius: 12px;
            padding: 0.85rem 1.25rem; text-decoration: none; font-weight: 700; font-size: 1rem;
        }
        .alert { background: rgba(255,255,255,0.03); border: 1px solid var(--line); border-radius: 12px; padding: 16px 18px; margin-bottom: 22px; }
        .panel { background: rgba(17,24,32,0.9); border: 1px solid var(--line); border-radius: 16px; padding: 18px 18px 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 18px 12px; text-align: left; border-bottom: 1px solid var(--line); }
        th { font-size: 0.95rem; color: var(--muted); font-weight: 600; }
        .badge { display: inline-block; padding: 6px 12px; border-radius: 999px; background: rgba(255,255,255,0.08); font-size: 0.82rem; }
        .actions { display: flex; gap: 8px; }
        .small-btn { border: 1px solid var(--line); background: transparent; color: var(--text); border-radius: 10px; padding: 0.55rem 0.9rem; text-decoration: none; display: inline-flex; align-items: center; }
        .danger-btn { background: var(--danger); border-color: var(--danger); }
        .meta { display: flex; align-items: center; margin-top: 16px; }
        .pager { display: flex; gap: 10px; align-items: center; }
        .pager a, .pager span { border: 1px solid var(--line); color: var(--text); text-decoration: none; background: rgba(255,255,255,0.02); padding: 8px 12px; border-radius: 8px; }
        .pager .current { background: var(--button); color: var(--button-text); }
        @media (max-width: 920px) { .shell { flex-direction: column; } .sidebar { width: 100%; } .content { padding: 20px 16px; } .page-header { flex-direction: column; align-items: flex-start; gap: 12px; } }
    </style>
</head>
<body>
    <div class="shell">
        <aside class="sidebar">
            <div class="brand">
                <span class="brand-mark" aria-hidden="true"></span>
                <span>Laravel Starter Kit</span>
            </div>
            <nav class="nav">
                <a class="nav-item" href="{{ route('dashboard') }}">Dashboard</a>
                <a class="nav-item active" href="{{ route('campaigns.index') }}">Campaigns</a>
                <a class="nav-item" href="{{ route('donors.index') }}">Donors</a>
                <a class="nav-item" href="{{ route('donation-logs.index') }}">Donation Logs</a>
            </nav>
        </aside>

        <main class="content">
            <div class="page-header">
                <div>
                    <p style="margin:0; color:#ef4444; letter-spacing:0.12em; font-weight:700; font-size:0.75rem; text-transform:uppercase;">Donation management</p>
                    <h1>Campaigns</h1>
                    <p class="subtitle">Manage blood drive events and campaign details.</p>
                </div>
                <a class="primary-btn" href="{{ route('campaigns.create') }}">+ New campaign</a>
            </div>

            @if (session('success'))
                <div class="alert">{{ session('success') }}</div>
            @endif

            <section class="panel">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Campaign name</th>
                            <th>Location</th>
                            <th>Drive date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($campaigns as $campaign)
                            <tr>
                                <td>{{ $campaign->id }}</td>
                                <td>{{ $campaign->campaign_name }}</td>
                                <td>{{ $campaign->campaign_location ?? 'N/A' }}</td>
                                <td>{{ $campaign->drive_date ? $campaign->drive_date->format('M j, Y') : 'N/A' }}</td>
                                <td><span class="badge">{{ $campaign->status }}</span></td>
                                <td>
                                    <div class="actions">
                                        <a class="small-btn" href="{{ route('campaigns.show', $campaign->id) }}">View</a>
                                        <a class="small-btn" href="{{ route('campaigns.edit', $campaign->id) }}">Edit</a>
                                        <form action="{{ route('campaigns.destroy', $campaign->id) }}" method="POST" onsubmit="return confirm('Delete this campaign?')" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="small-btn danger-btn" style="color:#fff;">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="padding: 18px; color: var(--muted);">No campaigns found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                @if ($campaigns->hasPages())
                    <div class="meta">
                        <div class="pager">
                            {{ $campaigns->links() }}
                        </div>
                    </div>
                @endif
            </section>
        </main>
    </div>
</body>
</html>
