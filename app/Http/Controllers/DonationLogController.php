<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDonationLogRequest;
use App\Http\Requests\UpdateDonationLogRequest;
use App\Models\DonationLog;
use App\Services\BloodDonationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DonationLogController extends Controller
{
    public function __construct(private readonly BloodDonationService $bloodDonationService)
    {
    }

    public function index(): View
    {
        $donationLogs = $this->bloodDonationService->getPaginatedDonationLogs();

        return view('donation-logs.index', compact('donationLogs'));
    }

    public function create(): View
    {
        $donors = $this->bloodDonationService->getDonorsForSelection();

        return view('donation-logs.create', compact('donors'));
    }

    public function store(StoreDonationLogRequest $request): RedirectResponse
    {
        $this->bloodDonationService->createDonationLog($request->validated());

        return redirect()->route('donation-logs.index')->with('success', 'Donation log created successfully!');
    }

    public function show(DonationLog $donationLog): View
    {
        return view('donation-logs.show', compact('donationLog'));
    }

    public function edit(DonationLog $donationLog): View
    {
        $donors = $this->bloodDonationService->getDonorsForSelection();

        return view('donation-logs.edit', compact('donationLog', 'donors'));
    }

    public function update(UpdateDonationLogRequest $request, DonationLog $donationLog): RedirectResponse
    {
        $this->bloodDonationService->updateDonationLog($donationLog, $request->validated());

        return redirect()->route('donation-logs.index')->with('success', 'Donation log updated successfully!');
    }

    public function destroy(DonationLog $donationLog): RedirectResponse
    {
        $this->bloodDonationService->deleteDonationLog($donationLog);

        return redirect()->route('donation-logs.index')->with('success', 'Donation log deleted successfully!');
    }
}
