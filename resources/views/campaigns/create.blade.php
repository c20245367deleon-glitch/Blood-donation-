<x-layouts.platform title="New campaign" active="campaigns">
    <header class="page-header">
        <div>
            <p class="eyebrow">Campaign management</p>
            <h1>Create campaign</h1>
            <p class="subtitle">Add a new blood drive to your program.</p>
        </div>
        <a class="secondary-btn" href="{{ route('campaigns.index') }}">Back to campaigns</a>
    </header>

    <section class="panel form-panel">
        <div class="panel-heading">
            <h2> Campaign Details</h2>
        </div>
        <div class="panel-body">
            @if ($errors->any())
            <ul class="error-list" role="alert">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
            @endif

            <form action="{{ route('campaigns.store') }}" method="POST">
                @csrf
                <div class="form-grid">
                    <div class="field field-full">
                        <label for="campaign_name">Campaign Name</label>
                        <input class="input" id="campaign_name" name="campaign_name" value="{{ old('campaign_name') }}" maxlength="255" required>
                        @error('campaign_name')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="field">
                        <label for="campaign_location">Location</label>
                        <input class="input" id="campaign_location" name="campaign_location" value="{{ old('campaign_location') }}" maxlength="255">
                        @error('campaign_location')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="field">
                        <label for="drive_date">Drive date</label>
                        <input class="input" id="drive_date" type="date" name="drive_date" value="{{ old('drive_date') }}">
                        @error('drive_date')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="field">
                        <label for="status">Status</label>
                        <select class="select" id="status" name="status" required>
                            @foreach (['Planned', 'Active', 'Completed', 'Cancelled'] as $status)
                            <option value="{{ $status }}" @selected(old('status', 'Planned' )===$status)>{{ $status }}</option>
                            @endforeach
                        </select>
                        @error('status')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="field">
                        <label for="blood_units_needed">Blood units needed</label>
                        <input class="input" id="blood_units_needed" type="number" name="blood_units_needed" value="{{ old('blood_units_needed') }}" min="1" step="1">
                        @error('blood_units_needed')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="field">
                        <span class="detail-label">Donors needed</span>
                        <strong id="donors_needed">Enter the number of units</strong>
                    </div>
                    <div class="field field-full">
                        <label for="notes">Notes</label>
                        <textarea class="textarea" id="notes" name="notes" maxlength="2000">{{ old('notes') }}</textarea>
                        @error('notes')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="form-actions">
                    <button class="primary-btn" type="submit">Save campaign</button>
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