<x-layouts.platform title="Donor details" active="donors">
    <header class="page-header">
        <div>
            <p class="eyebrow">Donor management</p>
            <h1>Donor details</h1>
            <p class="subtitle">Review donor information and donation history.</p>
        </div>
        <div class="actions">
            <a class="secondary-btn" href="{{ route('donors.index') }}">Back</a>
            <a class="primary-btn" href="{{ route('donors.edit', $donor) }}">Edit donor</a>
        </div>
    </header>

    <section class="panel form-panel">
        <div class="panel-heading">
            <h2>{{ $donor->donor_name }}</h2>
            <span class="badge badge-accent">{{ $donor->blood_type }}</span>
        </div>
        <div class="panel-body">
            <div class="detail-list">
                <div class="detail-row"><span class="detail-label">Donor ID</span><span class="detail-value">{{ $donor->id }}</span></div>
                <div class="detail-row"><span class="detail-label">Donor name</span><span class="detail-value">{{ $donor->donor_name }}</span></div>
                <div class="detail-row"><span class="detail-label">Blood type</span><span class="detail-value">{{ $donor->blood_type }}</span></div>
                <div class="detail-row"><span class="detail-label">Phone</span><span class="detail-value">{{ $donor->phone ?: 'Not provided' }}</span></div>
                <div class="detail-row"><span class="detail-label">Email</span><span class="detail-value">{{ $donor->email ?: 'Not provided' }}</span></div>
                <div class="detail-row"><span class="detail-label">Donation records</span><span class="detail-value">{{ $donor->donationLogs()->count() }}</span></div>
            </div>
        </div>
    </section>
</x-layouts.platform>
