<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donors</title>
    <style>
        :root {
            color-scheme: dark;
            --background: #090d12;
            --panel: #10171f;
            --text: #f3f5f8;
            --muted: #a4acb6;
            --line: rgba(255, 255, 255, 0.1);
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            background: var(--background);
            color: var(--text);
            font-family: Arial, sans-serif;
        }

        .layout { display: flex; min-height: 100vh; }
        aside { width: 220px; padding: 24px 16px; border-right: 1px solid var(--line); }
        .brand { margin: 4px 8px 32px; font-weight: 700; }
        nav { display: grid; gap: 8px; }
        nav a, .button {
            display: inline-flex;
            align-items: center;
            border: 1px solid transparent;
            border-radius: 10px;
            padding: 10px 12px;
            color: var(--muted);
            text-decoration: none;
        }
        nav a:hover, nav a[aria-current="page"] { background: rgba(255, 255, 255, 0.07); color: var(--text); }
        main { flex: 1; min-width: 0; padding: 34px clamp(18px, 4vw, 48px); }
        .header { display: flex; justify-content: space-between; align-items: center; gap: 20px; margin-bottom: 24px; }
        h1 { margin: 0; font-size: clamp(1.8rem, 3vw, 2.4rem); letter-spacing: -0.04em; }
        .subtitle { margin: 8px 0 0; color: var(--muted); }
        .button { justify-content: center; background: #f3f4f6; color: #0d1117; font-weight: 700; white-space: nowrap; }
        .notice, .panel { border: 1px solid var(--line); border-radius: 14px; background: var(--panel); }
        .notice { margin-bottom: 18px; padding: 14px 16px; }
        .panel { overflow-x: auto; padding: 8px 18px 16px; }
        table { width: 100%; min-width: 620px; border-collapse: collapse; }
        th, td { padding: 16px 12px; border-bottom: 1px solid var(--line); text-align: left; }
        th { color: var(--muted); font-size: 0.9rem; font-weight: 600; }
        tbody tr:last-child td { border-bottom: 0; }
        .badge { display: inline-block; border-radius: 999px; background: rgba(255, 255, 255, 0.08); padding: 5px 10px; }
        .actions { display: flex; align-items: center; gap: 8px; }
        .actions form { margin: 0; }
        .small-button { border: 1px solid var(--line); border-radius: 8px; background: transparent; padding: 7px 10px; color: var(--text); text-decoration: none; cursor: pointer; }
        .delete-button { border-color: #ef4444; background: #ef4444; color: white; }
        .empty { color: var(--muted); text-align: center; }
        .pagination { margin-top: 16px; }

        @media (max-width: 760px) {
            .layout { display: block; }
            aside { width: 100%; padding: 16px; border-right: 0; border-bottom: 1px solid var(--line); }
            .brand { margin: 4px 8px 16px; }
            nav { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            main { padding: 24px 16px; }
            .header { align-items: flex-start; flex-direction: column; }
        }
    </style>
</head>
<body>
    <div class="layout">
        <aside>
            <div class="brand">Blood Donation Management</div>
            <nav aria-label="Main navigation">
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <a href="{{ route('campaigns.index') }}">Campaigns</a>
                <a href="{{ route('donors.index') }}" aria-current="page">Donors</a>
                <a href="{{ route('donation-logs.index') }}">Donation Logs</a>
            </nav>
        </aside>

        <main>
            <header class="header">
                <div>
                    <h1>Donors</h1>
                    <p class="subtitle">Manage registered donors and their blood types.</p>
                </div>
                <a class="button" href="{{ route('donors.create') }}">+ Register donor</a>
            </header>

            @if (session('success'))
                <div class="notice" role="status">{{ session('success') }}</div>
            @endif

            <section class="panel" aria-label="Donor list">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Donor name</th>
                            <th>Blood type</th>
                            <th>Donation records</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($donors as $donor)
                            <tr>
                                <td>{{ $donor->id }}</td>
                                <td>{{ $donor->donor_name }}</td>
                                <td><span class="badge">{{ $donor->blood_type }}</span></td>
                                <td>{{ $donor->donation_logs_count }}</td>
                                <td>
                                    <div class="actions">
                                        <a class="small-button" href="{{ route('donors.show', $donor) }}">View</a>
                                        <a class="small-button" href="{{ route('donors.edit', $donor) }}">Edit</a>
                                        <form action="{{ route('donors.destroy', $donor) }}" method="POST" onsubmit="return confirm('Delete this donor?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="small-button delete-button" type="submit">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="empty" colspan="5">No donors found. Register a donor to get started.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                @if ($donors->hasPages())
                    <div class="pagination">{{ $donors->links() }}</div>
                @endif
            </section>
        </main>
    </div>
</body>
</html>
