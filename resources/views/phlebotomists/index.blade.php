<x-layouts.platform title="Phlebotomists" active="phlebotomists">
    <header class="page-header">
        <div>
            <p class="eyebrow">Blood donation program</p>
            <h1>Phlebotomists</h1>
            <p class="subtitle">Manage licensed staff who collect and process donations.</p>
        </div>
        <a class="primary-btn" href="{{ route('phlebotomists.create') }}">＋ New phlebotomist</a>
    </header>

    @if (session('success'))
        <div class="alert" role="status">{{ session('success') }}</div>
    @endif

    <section class="panel" aria-labelledby="phlebotomist-list-title">
        <div class="panel-heading">
            <h2 id="phlebotomist-list-title">Staff records</h2>
            <span class="badge">{{ $phlebotomists->total() }} total</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Name</th>
                        <th scope="col">License number</th>
                        <th scope="col">Phone</th>
                        <th scope="col">Email</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($phlebotomists as $phlebotomist)
                        <tr>
                            <td><strong>{{ $phlebotomist->name }}</strong></td>
                            <td><span class="badge">{{ $phlebotomist->license_number }}</span></td>
                            <td>{{ $phlebotomist->phone ?: '—' }}</td>
                            <td>{{ $phlebotomist->email ?: '—' }}</td>
                            <td>
                                <div class="actions">
                                    <a class="small-btn" href="{{ route('phlebotomists.show', $phlebotomist) }}">View</a>
                                    <a class="small-btn" href="{{ route('phlebotomists.edit', $phlebotomist) }}">Edit</a>
                                    <form action="{{ route('phlebotomists.destroy', $phlebotomist) }}" method="POST" onsubmit="return confirm('Delete this phlebotomist?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="small-btn danger-btn" type="submit">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <strong>No phlebotomists registered</strong>
                                    Add a licensed staff member to complete the platform.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($phlebotomists->hasPages())
            <div class="pagination-wrap">{{ $phlebotomists->links() }}</div>
        @endif
    </section>
</x-layouts.platform>
