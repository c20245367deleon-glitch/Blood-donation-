<x-layouts.platform title="Donors" active="donors">
    <header class="page-header">
        <div>
            <p class="eyebrow">Blood donation program</p>
            <h1>Donors</h1>
            <p class="subtitle">Manage donor records and blood type information.</p>
        </div>
        <a class="primary-btn" href="{{ route('donors.create') }}">＋ New donor</a>
    </header>

    @if (session('success'))
        <div class="alert" role="status">{{ session('success') }}</div>
    @endif

    <section class="panel" aria-labelledby="donor-list-title">
        <div class="panel-heading">
            <h2 id="donor-list-title">Donor records</h2>
            <span class="badge">{{ $donors->total() }} total</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Donor</th>
                        <th scope="col">Blood type</th>
                        <th scope="col">Donation records</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($donors as $donor)
                        <tr>
                            <td><strong>{{ $donor->donor_name }}</strong></td>
                            <td><span class="badge badge-accent">{{ $donor->blood_type }}</span></td>
                            <td>{{ $donor->donation_logs_count }}</td>
                            <td>
                                <div class="actions">
                                    <a class="small-btn" href="{{ route('donors.show', $donor) }}">View</a>
                                    <a class="small-btn" href="{{ route('donors.edit', $donor) }}">Edit</a>
                                    <form action="{{ route('donors.destroy', $donor) }}" method="POST" onsubmit="return confirm('Delete this donor?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="small-btn danger-btn" type="submit">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">
                                <div class="empty-state">
                                    <strong>No donors registered</strong>
                                    Add a donor record to begin tracking donations.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($donors->hasPages())
            <div class="pagination-wrap">{{ $donors->links('pagination::simple-tailwind') }}</div>
        @endif
    </section>
</x-layouts.platform>
