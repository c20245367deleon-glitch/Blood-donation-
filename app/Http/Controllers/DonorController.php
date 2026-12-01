<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDonorRequest;
use App\Http\Requests\UpdateDonorRequest;
use App\Models\Donor;
use App\Services\BloodDonationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DonorController extends Controller
{
    public function __construct(private readonly BloodDonationService $bloodDonationService)
    {
    }

    public function index(): View
    {
        $donors = $this->bloodDonationService->getPaginatedDonors();

        return view('donors.index', compact('donors'));
    }

    public function create(): View
    {
        return view('donors.create');
    }

    public function store(StoreDonorRequest $request): RedirectResponse
    {
        $this->bloodDonationService->createDonor($request->validated());

        return redirect()->route('donors.index')->with('success', 'Donor registered successfully!');
    }

    public function show(Donor $donor): View
    {
        return view('donors.show', compact('donor'));
    }

    public function edit(Donor $donor): View
    {
        return view('donors.edit', compact('donor'));
    }

    public function update(UpdateDonorRequest $request, Donor $donor): RedirectResponse
    {
        $this->bloodDonationService->updateDonor($donor, $request->validated());

        return redirect()->route('donors.index')->with('success', 'Donor updated successfully!');
    }

    public function destroy(Donor $donor): RedirectResponse
    {
        $this->bloodDonationService->deleteDonor($donor);

        return redirect()->route('donors.index')->with('success', 'Donor deleted successfully!');
    }
}
