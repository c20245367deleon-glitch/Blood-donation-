<x-layouts.platform title="Donation logs" active="donation-logs">
    <header class="page-header">
        <div>
            <p class="eyebrow">Blood donation program</p>
            <h1>Donation logs</h1>
            <p class="subtitle">Track donation activity and manage individual records.</p>
        </div>
        <a class="primary-btn" href="{{ route('donation-logs.create') }}">＋ New donation</a>
    </header>

    @if (session('success'))
        <div class="alert" role="status">{{ session('success') }}</div>
    @endif

    <section class="panel" aria-labelledby="donation-list-title">
        <div class="panel-heading">
            <h2 id="donation-list-title">Donation records</h2>
            <span class="badge">{{ $donationLogs->total() }} total</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Record</th>
                        <th scope="col">Donor</th>
                        <th scope="col">Donation date</th>
                        <th scope="col">Volume (mL)</th>
                        <th scope="col">Status</th>
                        <th scope="col">Notes</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($donationLogs as $record)
                        <tr>
                            <td><strong>#{{ $record->id }}</strong></td>
                            <td><strong>{{ $record->donor?->donor_name ?? 'Unknown donor' }}</strong></td>
                            <td>{{ $record->donation_date?->format('M j, Y') ?? '—' }}</td>
                            <td>{{ number_format((float) $record->amount, 0) }} mL</td>
                            <td><span class="badge badge-accent">{{ $record->status }}</span></td>
                            <td class="text-muted">{{ \Illuminate\Support\Str::limit($record->notes ?: '—', 28) }}</td>
                            <td>
                                <div class="actions">
                                    <a class="small-btn" href="{{ route('donation-logs.show', $record) }}">View</a>
                                    <a class="small-btn" href="{{ route('donation-logs.edit', $record) }}">Edit</a>
                                    <form action="{{ route('donation-logs.destroy', $record) }}" method="POST" onsubmit="return confirm('Delete this donation record?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="small-btn danger-btn" type="submit">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <strong>No donation records</strong>
                                    New donation entries will appear here.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($donationLogs->hasPages())
            <div class="pagination-wrap">{{ $donationLogs->links() }}</div>
        @endif
    </section>
</x-layouts.platform>
