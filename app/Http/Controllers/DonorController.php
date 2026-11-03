
<?php

namespace App\Http\Controllers;

use App\Models\Donor;
use Illuminate\Http\Request;

class DonorController extends Controller
{
    public function index()
    {
        $donors = Donor::withCount('donationLogs')
            ->latest()
            ->paginate(10);

        return view('donors.index', compact('donors'));
    }

    public function create()
    {
        return view('donors.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'donor_name' => 'required|string|max:255',
            'blood_type' => 'required|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
        ]);

        Donor::create($validated);

        return redirect()
            ->route('donors.index')
            ->with('success', 'Donor registered successfully!');
    }

    public function update(Request $request, Donor $donor)
    {
        $validated = $request->validate([
            'donor_name' => 'required|string|max:255',
            'blood_type' => 'required|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
        ]);

        $donor->update($validated);

        return redirect()
            ->route('donors.index')
            ->with('success', 'Donor updated successfully!');
    }
}
