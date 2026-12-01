<x-layouts.platform title="Edit phlebotomist" active="phlebotomists">
    <header class="page-header">
        <div>
            <p class="eyebrow">Phlebotomist management</p>
            <h1>Edit phlebotomist</h1>
            <p class="subtitle">Update {{ $phlebotomist->name }}'s staff information.</p>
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
            <form action="{{ route('phlebotomists.update', $phlebotomist) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-grid">
                    <div class="field">
                        <label for="name">Full name</label>
                        <input class="input" id="name" name="name" value="{{ old('name', $phlebotomist->name) }}" maxlength="255" required>
                    </div>
                    <div class="field">
                        <label for="license_number">License number</label>
                        <input class="input" id="license_number" name="license_number" value="{{ old('license_number', $phlebotomist->license_number) }}" maxlength="100" required>
                    </div>
                    <div class="field">
                        <label for="phone">Phone</label>
                        <input class="input" id="phone" name="phone" value="{{ old('phone', $phlebotomist->phone) }}" maxlength="50">
                    </div>
                    <div class="field">
                        <label for="email">Email</label>
                        <input class="input" id="email" type="email" name="email" value="{{ old('email', $phlebotomist->email) }}" maxlength="255">
                    </div>
                </div>
                <div class="form-actions">
                    <button class="primary-btn" type="submit">Update phlebotomist</button>
                    <a class="secondary-btn" href="{{ route('phlebotomists.index') }}">Cancel</a>
                </div>
            </form>
        </div>
    </section>
</x-layouts.platform>
