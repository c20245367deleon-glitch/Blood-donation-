<x-layouts.platform title="Phlebotomist details" active="phlebotomists">
    <header class="page-header">
        <div>
            <p class="eyebrow">Phlebotomist management</p>
            <h1>Phlebotomist details</h1>
            <p class="subtitle">Review staff and license information.</p>
        </div>
        <div class="actions">
            <a class="secondary-btn" href="{{ route('phlebotomists.index') }}">Back</a>
            <a class="primary-btn" href="{{ route('phlebotomists.edit', $phlebotomist) }}">Edit staff</a>
        </div>
    </header>

    <section class="panel form-panel">
        <div class="panel-heading">
            <h2>{{ $phlebotomist->name }}</h2>
            <span class="badge">{{ $phlebotomist->license_number }}</span>
        </div>
        <div class="panel-body">
            <div class="detail-list">
                <div class="detail-row"><span class="detail-label">Staff ID</span><span class="detail-value">{{ $phlebotomist->id }}</span></div>
                <div class="detail-row"><span class="detail-label">Full name</span><span class="detail-value">{{ $phlebotomist->name }}</span></div>
                <div class="detail-row"><span class="detail-label">License number</span><span class="detail-value">{{ $phlebotomist->license_number }}</span></div>
                <div class="detail-row"><span class="detail-label">Phone</span><span class="detail-value">{{ $phlebotomist->phone ?: 'Not provided' }}</span></div>
                <div class="detail-row"><span class="detail-label">Email</span><span class="detail-value">{{ $phlebotomist->email ?: 'Not provided' }}</span></div>
            </div>
        </div>
    </section>
</x-layouts.platform>
