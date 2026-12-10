<x-layouts.platform title="Edit campaign" active="campaigns">
    <header class="page-header">
        <div>
            <p class="eyebrow">Campaign management</p>
            <h1>Edit campaign</h1>
            <p class="subtitle">Update details for {{ $campaign->campaign_name }}.</p>
        </div>
        <a class="secondary-btn" href="{{ route('campaigns.index') }}">Back to campaigns</a>
    </header>

    <section class="panel form-panel">
        <div class="panel-heading"><h2>Campaign details</h2></div>
        <div class="panel-body">
            @if ($errors->any())
                <ul class="error-list" role="alert">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <form action="{{ route('campaigns.update', $campaign) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-grid">
                    <div class="field field-full">
                        <label for="campaign_name">Campaign name</label>
                        <input class="input" id="campaign_name" name="campaign_name" value="{{ old('campaign_name', $campaign->campaign_name) }}" maxlength="255" required>
                        @error('campaign_name')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="field">
                        <label for="campaign_location">Location</label>
                        <input class="input" id="campaign_location" name="campaign_location" value="{{ old('campaign_location', $campaign->campaign_location) }}" maxlength="255">
                        @error('campaign_location')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="field">
                        <label for="drive_date">Drive date</label>
                        <input class="input" id="drive_date" type="date" name="drive_date" value="{{ old('drive_date', $campaign->drive_date?->format('Y-m-d')) }}">
                        @error('drive_date')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="field">
                        <label for="status">Status</label>
                        <select class="select" id="status" name="status" required>
                            @foreach (['Planned', 'Active', 'Completed', 'Cancelled'] as $status)
                                <option value="{{ $status }}" @selected(old('status', $campaign->status) === $status)>{{ $status }}</option>
                            @endforeach
                        </select>
                        @error('status')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="field">
                        <label for="blood_units_needed">Blood units needed</label>
                        <input class="input" id="blood_units_needed" type="number" name="blood_units_needed" value="{{ old('blood_units_needed', $campaign->blood_units_needed) }}" min="1" step="1">
                        @error('blood_units_needed')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="field">
                        <span class="detail-label">Donors needed</span>
                        <strong id="donors_needed">{{ $campaign->blood_units_needed ? $campaign->blood_units_needed . ' ' . \Illuminate\Support\Str::plural('donor', $campaign->blood_units_needed) : 'Enter the number of units' }}</strong>
                    </div>
                    <div class="field field-full">
                        <label for="notes">Notes</label>
                        <textarea class="textarea" id="notes" name="notes" maxlength="2000">{{ old('notes', $campaign->notes) }}</textarea>
                        @error('notes')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="form-actions">
                    <button class="primary-btn" type="submit">Update campaign</button>
                    <a class="secondary-btn" href="{{ route('campaigns.index') }}">Cancel</a>
                </div>
            </form>
        </div>
    </section>
    <script>
        const bloodUnitsInput = document.getElementById('blood_units_needed');
        const donorsNeeded = document.getElementById('donors_needed');

        function updateDonorsNeeded() {
            const units = Number.parseInt(bloodUnitsInput.value, 10);
            donorsNeeded.textContent = Number.isInteger(units) && units > 0
                ? units.toLocaleString() + (units === 1 ? ' donor' : ' donors')
                : 'Enter the number of units';
        }

        bloodUnitsInput.addEventListener('input', updateDonorsNeeded);
        updateDonorsNeeded();
    </script>
</x-layouts.platform>
