<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donors</title>
    <style>
        :root {
            --bg: #090d12;
            --panel: #10171f;
            --panel-strong: #151d28;
            --muted: #a4acb6;
            --text: #f3f5f8;
            --line: rgba(255,255,255,0.08);
            --soft: rgba(255,255,255,0.04);
            --button: #f3f4f6;
            --button-text: #0d1117;
            --danger: #ef4444;
            --danger-strong: #dc2626;
        }

        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
        }

        .app-shell {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 220px;
            background: rgba(10, 14, 19, 0.95);
            border-right: 1px solid var(--line);
            padding: 22px 16px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 4px 0 28px;
            font-weight: 700;
            font-size: 1.1rem;
        }

        .brand-mark {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: linear-gradient(135deg, #f4f4f5, #dfe3e8);
            position: relative;
            display: inline-block;
        }

        .brand-mark::before {
            content: "";
            position: absolute;
            inset: 5px;
            background: #111827;
            border-radius: 50% 50% 45% 45%;
        }

        .nav {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-top: 28px;
            color: var(--muted);
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 10px;
            text-decoration: none;
            color: inherit;
            font-weight: 500;
        }

        .nav-item.active {
            background: rgba(255,255,255,0.06);
            color: var(--text);
        }

        .nav-icon {
            opacity: 0.8;
            font-size: 0.9rem;
        }

        .content {
            flex: 1;
            padding: 34px 38px 40px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
        }

        .page-title {
            font-size: 2.2rem;
            font-weight: 700;
            margin: 0;
            letter-spacing: -0.04em;
        }

        .subtitle {
            margin: 6px 0 0;
            color: var(--muted);
            font-size: 1.1rem;
        }

        .primary-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: var(--button);
            color: var(--button-text);
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            padding: 0.9rem 1.3rem;
            text-decoration: none;
            cursor: pointer;
        }

        .alert {
            padding: 16px 18px;
            background: rgba(255,255,255,0.04);
            border: 1px solid var(--line);
            border-radius: 12px;
            margin-bottom: 28px;
            color: var(--text);
        }

        .panel {
            background: rgba(17, 24, 32, 0.9);
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 22px 20px 12px;
        }

        .section-title {
            margin: 0 0 18px;
            font-size: 1.1rem;
            font-weight: 700;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 16px 12px;
            text-align: left;
            border-bottom: 1px solid var(--line);
            color: var(--text);
        }

        th {
            color: var(--muted);
            font-weight: 600;
            font-size: 0.9rem;
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .small-btn {
            border: 1px solid var(--line);
            background: transparent;
            color: var(--text);
            border-radius: 10px;
            padding: 0.5rem 0.9rem;
            text-decoration: none;
            font-size: 0.9rem;
            cursor: pointer;
            display: inline-block;
        }

        .danger-btn {
            background: var(--danger);
            border-color: var(--danger);
            color: white;
        }

        .danger-btn:hover {
            background: var(--danger-strong);
        }

        .meta-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 18px;
            color: var(--muted);
        }

        .pager {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .pager a, .pager span {
            display: inline-flex;
            min-width: 32px;
            height: 32px;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            background: transparent;
            border: 1px solid var(--line);
            color: var(--text);
            text-decoration: none;
            padding: 0 10px;
        }

        .pager .current {
            background: var(--button);
            border-color: var(--button);
            color: var(--button-text);
        }

        @media (max-width: 820px) {
            .app-shell {
                flex-direction: column;
            }
            .sidebar {
                width: 100%;
            }
            .content {
                padding: 24px 16px;
            }
            .topbar {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }
        }
    </style>
</head>
<body>
    <div class="app-shell">
        <aside class="sidebar">
            <div class="brand">
                <span class="brand-mark" aria-hidden="true"></span>
                <span>Laravel Starter Kit</span>
            </div>

            <nav class="nav" aria-label="Sidebar navigation">
                <a class="nav-item" href="{{ route('dashboard') }}"><span class="nav-icon">◫</span> Dashboard</a>
                <a class="nav-item active" href="{{ route('donors.index') }}"><span class="nav-icon">◌</span> Donors</a>
                <a class="nav-item" href="{{ route('donation-logs.index') }}"><span class="nav-icon">◍</span> Donation Logs</a>
            </nav>
        </aside>

        <main class="content">
            <div class="topbar">
                <div>
                    <h1 class="page-title">Donors</h1>
                    <p class="subtitle">Manage donor records and blood type information.</p>
                </div>
                <a class="primary-btn" href="{{ route('donors.create') }}">+ New donor</a>
            </div>

            @if (session('success'))
                <div class="alert">{{ session('success') }}</div>
            @endif

            <section class="panel">
                <h2 class="section-title">Donor records</h2>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Donor name</th>
                            <th>Blood type</th>
                            <th>Donation logs</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($donors as $donor)
                            <tr>
                                <td>{{ $donor->id }}</td>
                                <td>{{ $donor->donor_name }}</td>
                                <td>{{ $donor->blood_type }}</td>
                                <td>{{ $donor->donation_logs_count ?? $donor->donationLogs()->count() }}</td>
                                <td>
                                    <div class="actions">
                                        <a class="small-btn" href="{{ route('donors.show', $donor->id) }}">View</a>
                                        <a class="small-btn" href="{{ route('donors.edit', $donor->id) }}">Edit</a>
                                        <form action="{{ route('donors.destroy', $donor->id) }}" method="POST" onsubmit="return confirm('Delete this donor?')" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="small-btn danger-btn">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="padding: 18px; color: var(--muted);">No donors found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                @if ($donors->hasPages())
                    <div class="meta-row">
                        <div>{{ $donors->firstItem() ?? 0 }}-{{ $donors->lastItem() ?? 0 }} of {{ $donors->total() }}</div>
                        <div class="pager">
                            {{ $donors->links('pagination::simple-tailwind') }}
                        </div>
                    </div>
                @endif
            </section>
        </main>
    </div>
</body>
</html>
