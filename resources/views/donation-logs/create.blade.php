<x-layouts.platform title="New donation" active="donation-logs">
    <header class="page-header">
        <div>
            <p class="eyebrow">Donation management</p>
            <h1>Record donation</h1>
            <p class="subtitle">Create a donation record and associate it with a donor.</p>
        </div>
        <a class="secondary-btn" href="{{ route('donation-logs.index') }}">Back to records</a>
    </header>

    <section class="panel form-panel">
        <div class="panel-heading"><h2>Donation information</h2></div>
        <div class="panel-body">
            @if ($errors->any())
                <ul class="error-list" role="alert">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            @if ($donors->isEmpty())
                <div class="alert">Register a donor before creating a donation record.</div>
            @endif

            <form action="{{ route('donation-logs.store') }}" method="POST">
                @csrf
                <div class="form-grid">
                    <div class="field field-full">
                        <label for="donor_id">Donor</label>
                        <select class="select" id="donor_id" name="donor_id" required>
                            <option value="">Select donor</option>
                            @foreach ($donors as $donor)
                                <option value="{{ $donor->id }}" @selected((string) old('donor_id') === (string) $donor->id)>{{ $donor->donor_name }}</option>
                            @endforeach
                        </select>
                        @error('donor_id')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="field">
                        <label for="donation_date">Donation date</label>
                        <input class="input" id="donation_date" type="date" name="donation_date" value="{{ old('donation_date') }}" required>
                        @error('donation_date')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="field">
                        <label for="amount">Volume (mL)</label>
                        <input class="input" id="amount" type="number" step="0.01" min="0" name="amount" value="{{ old('amount') }}" required>
                        @error('amount')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="field">
                        <label for="status">Status</label>
                        <select class="select" id="status" name="status" required>
                            @foreach (['Pending', 'Completed', 'Cancelled'] as $status)
                                <option value="{{ $status }}" @selected(old('status', 'Pending') === $status)>{{ $status }}</option>
                            @endforeach
                        </select>
                        @error('status')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="field field-full">
                        <label for="notes">Notes</label>
                        <textarea class="textarea" id="notes" name="notes" maxlength="2000">{{ old('notes') }}</textarea>
                        @error('notes')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="form-actions">
                    <button class="primary-btn" type="submit" @disabled($donors->isEmpty())>Save donation</button>
                    <a class="secondary-btn" href="{{ route('donation-logs.index') }}">Cancel</a>
                </div>
            </form>
        </div>
    </section>
</x-layouts.platform>
