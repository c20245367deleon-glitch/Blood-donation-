<?php

namespace App\Http\Controllers;

use App\Models\DonationLog;
use App\Models\Donor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DonationLogController extends Controller
{
    public function index(): View
    {
        $donationLogs = DonationLog::with('donor')
            ->latest()
            ->paginate(10);

        return view('donation-logs.index', compact('donationLogs'));
    }

    public function create(): View
    {
        $donors = Donor::orderBy('donor_name')->get();

        return view('donation-logs.create', compact('donors'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'donor_id' => ['required', 'exists:donors,id'],
            'donation_date' => ['required', 'date'],
            'amount' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'string', 'in:Pending,Completed,Cancelled'],
            'notes' => ['nullable', 'string'],
        ]);

        DonationLog::create($validated);

        return redirect()->route('donation-logs.index')->with('success', 'Donation log created successfully!');
    }

    public function show(DonationLog $donationLog): View
    {
        return view('donation-logs.show', compact('donationLog'));
    }

    public function edit(DonationLog $donationLog): View
    {
        $donors = Donor::orderBy('donor_name')->get();

        return view('donation-logs.edit', compact('donationLog', 'donors'));
    }

    public function update(Request $request, DonationLog $donationLog): RedirectResponse
    {
        $validated = $request->validate([
            'donor_id' => ['required', 'exists:donors,id'],
            'donation_date' => ['required', 'date'],
            'amount' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'string', 'in:Pending,Completed,Cancelled'],
            'notes' => ['nullable', 'string'],
        ]);

        $donationLog->update($validated);

        return redirect()->route('donation-logs.index')->with('success', 'Donation log updated successfully!');
    }

    public function destroy(DonationLog $donationLog): RedirectResponse
    {
        $donationLog->delete();

        return redirect()->route('donation-logs.index')->with('success', 'Donation log deleted successfully!');
    }
}
