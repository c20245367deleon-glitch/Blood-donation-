<x-layouts.platform title="New donor" active="donors">
    <header class="page-header">
        <div>
            <p class="eyebrow">Donor management</p>
            <h1>Register donor</h1>
            <p class="subtitle">Add a donor and record their blood type.</p>
        </div>
        <a class="secondary-btn" href="{{ route('donors.index') }}">Back to donors</a>
    </header>

    <section class="panel form-panel">
        <div class="panel-heading"><h2>Donor information</h2></div>
        <div class="panel-body">
            @if ($errors->any())
                <ul class="error-list" role="alert">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <form action="{{ route('donors.store') }}" method="POST">
                @csrf
                <div class="form-grid">
                    <div class="field field-full">
                        <label for="donor_name">Donor name</label>
                        <input class="input" id="donor_name" name="donor_name" value="{{ old('donor_name') }}" maxlength="255" autocomplete="name" required>
                        @error('donor_name')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="field">
                        <label for="blood_type">Blood type</label>
                        <select class="select" id="blood_type" name="blood_type" required>
                            <option value="">Select blood type</option>
                            @foreach (['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $type)
                                <option value="{{ $type }}" @selected(old('blood_type') === $type)>{{ $type }}</option>
                            @endforeach
                        </select>
                        @error('blood_type')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="field">
                        <label for="phone">Phone</label>
                        <input class="input" id="phone" name="phone" value="{{ old('phone') }}" maxlength="50">
                        @error('phone')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="field">
                        <label for="email">Email</label>
                        <input class="input" id="email" type="email" name="email" value="{{ old('email') }}" maxlength="255">
                        @error('email')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="form-actions">
                    <button class="primary-btn" type="submit">Save donor</button>
                    <a class="secondary-btn" href="{{ route('donors.index') }}">Cancel</a>
                </div>
            </form>
        </div>
    </section>
</x-layouts.platform>
