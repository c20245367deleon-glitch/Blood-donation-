<x-layouts.platform title="New phlebotomist" active="phlebotomists">
    <header class="page-header">
        <div>
            <p class="eyebrow">Phlebotomist management</p>
            <h1>Add phlebotomist</h1>
            <p class="subtitle">Register a licensed donation staff member.</p>
        </div>
        <a class="secondary-btn" href="{{ route('phlebotomists.index') }}">Back to staff</a>
    </header>

    <section class="panel form-panel">
        <div class="panel-heading"><h2>Staff information</h2></div>
        <div class="panel-body">
            @if ($errors->any())
                <ul class="error-list" role="alert">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif
            <form action="{{ route('phlebotomists.store') }}" method="POST">
                @csrf
                <div class="form-grid">
                    <div class="field">
                        <label for="name">Full name</label>
                        <input class="input" id="name" name="name" value="{{ old('name') }}" maxlength="255" required>
                        @error('name')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="field">
                        <label for="license_number">License number</label>
                        <input class="input" id="license_number" name="license_number" value="{{ old('license_number') }}" maxlength="100" required>
                        @error('license_number')<span class="field-error">{{ $message }}</span>@enderror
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
                    <button class="primary-btn" type="submit">Save phlebotomist</button>
                    <a class="secondary-btn" href="{{ route('phlebotomists.index') }}">Cancel</a>
                </div>
            </form>
        </div>
    </section>
</x-layouts.platform>
