<x-layouts.platform title="Donation details" active="donation-logs">
    <header class="page-header">
        <div>
            <p class="eyebrow">Donation management</p>
            <h1>Donation details</h1>
            <p class="subtitle">Review this donation record.</p>
        </div>
        <div class="actions">
            <a class="secondary-btn" href="{{ route('donation-logs.index') }}">Back</a>
            <a class="primary-btn" href="{{ route('donation-logs.edit', $donationLog) }}">Edit record</a>
        </div>
    </header>

    <section class="panel form-panel">
        <div class="panel-heading">
            <h2>Donation #{{ $donationLog->id }}</h2>
            <span class="badge badge-accent">{{ $donationLog->status }}</span>
        </div>
        <div class="panel-body">
            <div class="detail-list">
                <div class="detail-row"><span class="detail-label">Donor</span><span class="detail-value">{{ $donationLog->donor?->donor_name ?? 'Unknown donor' }}</span></div>
                <div class="detail-row"><span class="detail-label">Donation date</span><span class="detail-value">{{ $donationLog->donation_date?->format('M j, Y') ?? 'Not provided' }}</span></div>
                <div class="detail-row"><span class="detail-label">Volume</span><span class="detail-value">{{ number_format((float) $donationLog->amount, 0) }} mL</span></div>
                <div class="detail-row"><span class="detail-label">Status</span><span class="detail-value">{{ $donationLog->status }}</span></div>
                <div class="detail-row"><span class="detail-label">Notes</span><span class="detail-value">{{ $donationLog->notes ?: 'No notes' }}</span></div>
            </div>
        </div>
    </section>
</x-layouts.platform>
