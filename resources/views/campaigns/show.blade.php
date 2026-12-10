<x-layouts.platform title="Campaign details" active="campaigns">
    <header class="page-header">
        <div>
            <p class="eyebrow">Campaign management</p>
            <h1>Campaign details</h1>
            <p class="subtitle">Review campaign information and current status.</p>
        </div>
        <div class="actions">
            <a class="secondary-btn" href="{{ route('campaigns.index') }}">Back</a>
            <a class="primary-btn" href="{{ route('campaigns.edit', $campaign) }}">Edit campaign</a>
        </div>
    </header>

    <section class="panel form-panel">
        <div class="panel-heading">
            <h2>{{ $campaign->campaign_name }}</h2>
            <span class="badge badge-accent">{{ $campaign->status }}</span>
        </div>
        <div class="panel-body">
            <div class="detail-list">
                <div class="detail-row"><span class="detail-label">Campaign ID</span><span class="detail-value">{{ $campaign->id }}</span></div>
                <div class="detail-row"><span class="detail-label">Location</span><span class="detail-value">{{ $campaign->campaign_location ?? 'Not provided' }}</span></div>
                <div class="detail-row"><span class="detail-label">Drive date</span><span class="detail-value">{{ $campaign->drive_date?->format('M j, Y') ?? 'Not scheduled' }}</span></div>
                <div class="detail-row"><span class="detail-label">Blood units needed</span><span class="detail-value">{{ $campaign->blood_units_needed ?? 'Not specified' }}</span></div>
                <div class="detail-row"><span class="detail-label">Donors needed</span><span class="detail-value">{{ $campaign->blood_units_needed ? $campaign->blood_units_needed . ' ' . \Illuminate\Support\Str::plural('donor', $campaign->blood_units_needed) : 'Not specified' }}</span></div>
                <div class="detail-row"><span class="detail-label">Notes</span><span class="detail-value">{{ $campaign->notes ?: 'No notes' }}</span></div>
            </div>
        </div>
    </section>
</x-layouts.platform>
