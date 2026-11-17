<?php

namespace App\Http\Controllers;

use App\Models\Donor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DonorController extends Controller
{
    public function index(): View
    {
        $donors = Donor::withCount('donationLogs')
            ->latest()
            ->paginate(10);

        return view('donors.index', compact('donors'));
    }

    public function create(): View
    {
        return view('donors.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'donor_name' => ['required', 'string', 'max:255'],
            'blood_type' => ['required', 'string', 'in:A+,A-,B+,B-,AB+,AB-,O+,O-'],
        ]);

        Donor::create($validated);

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

    public function update(Request $request, Donor $donor): RedirectResponse
    {
        $validated = $request->validate([
            'donor_name' => ['required', 'string', 'max:255'],
            'blood_type' => ['required', 'string', 'in:A+,A-,B+,B-,AB+,AB-,O+,O-'],
        ]);

        $donor->update($validated);

        return redirect()->route('donors.index')->with('success', 'Donor updated successfully!');
    }

    public function destroy(Donor $donor): RedirectResponse
    {
        $donor->delete();

        return redirect()->route('donors.index')->with('success', 'Donor deleted successfully!');
    }
}
