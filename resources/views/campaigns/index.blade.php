<x-layouts.platform title="Campaigns" active="campaigns">
    <header class="page-header">
        <div>
            <p class="eyebrow">Blood donation program</p>
            <h1>Campaigns</h1>
            <p class="subtitle">Organize blood drives and keep campaign details up to date.</p>
        </div>
        <a class="primary-btn" href="{{ route('campaigns.create') }}">＋ New campaign</a>
    </header>

    @if (session('success'))
        <div class="alert" role="status">{{ session('success') }}</div>
    @endif

    <section class="panel" aria-labelledby="campaign-list-title">
        <div class="panel-heading">
            <h2 id="campaign-list-title">Campaign records</h2>
            <span class="badge">{{ $campaigns->total() }} total</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Campaign</th>
                        <th scope="col">Location</th>
                        <th scope="col">Drive date</th>
                        <th scope="col">Donors needed</th>
                        <th scope="col">Status</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($campaigns as $campaign)
                        <tr>
                            <td><strong>{{ $campaign->campaign_name }}</strong></td>
                            <td>{{ $campaign->campaign_location ?? '—' }}</td>
                            <td>{{ $campaign->drive_date?->format('M j, Y') ?? '—' }}</td>
                            <td>{{ $campaign->blood_units_needed ? $campaign->blood_units_needed . ' ' . \Illuminate\Support\Str::plural('donor', $campaign->blood_units_needed) : '—' }}</td>
                            <td><span class="badge badge-accent">{{ $campaign->status }}</span></td>
                            <td>
                                <div class="actions">
                                    <a class="small-btn" href="{{ route('campaigns.show', $campaign) }}">View</a>
                                    <a class="small-btn" href="{{ route('campaigns.edit', $campaign) }}">Edit</a>
                                    <form action="{{ route('campaigns.destroy', $campaign) }}" method="POST" onsubmit="return confirm('Delete this campaign?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="small-btn danger-btn" type="submit">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <strong>No campaigns yet</strong>
                                    Create a campaign to start organizing a blood drive.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($campaigns->hasPages())
            <div class="pagination-wrap">{{ $campaigns->links() }}</div>
        @endif
    </section>
</x-layouts.platform>
