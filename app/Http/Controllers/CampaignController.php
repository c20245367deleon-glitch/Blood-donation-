<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CampaignController extends Controller
{
    public function index(): View
    {
        $campaigns = Campaign::query()->latest()->paginate(10);

        return view('campaigns.index', compact('campaigns'));
    }

    public function create(): View
    {
        return view('campaigns.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'campaign_name' => ['required', 'string', 'max:255'],
            'campaign_location' => ['nullable', 'string', 'max:255'],
            'drive_date' => ['nullable', 'date'],
            'status' => ['required', 'string', 'in:Planned,Active,Completed,Cancelled'],
            'notes' => ['nullable', 'string'],
        ]);

        Campaign::create($validated);

        return redirect()->route('campaigns.index')->with('success', 'Campaign created successfully!');
    }

    public function show(Campaign $campaign): View
    {
        return view('campaigns.show', compact('campaign'));
    }

    public function edit(Campaign $campaign): View
    {
        return view('campaigns.edit', compact('campaign'));
    }

    public function update(Request $request, Campaign $campaign): RedirectResponse
    {
        $validated = $request->validate([
            'campaign_name' => ['required', 'string', 'max:255'],
            'campaign_location' => ['nullable', 'string', 'max:255'],
            'drive_date' => ['nullable', 'date'],
            'status' => ['required', 'string', 'in:Planned,Active,Completed,Cancelled'],
            'notes' => ['nullable', 'string'],
        ]);

        $campaign->update($validated);

        return redirect()->route('campaigns.index')->with('success', 'Campaign updated successfully!');
    }

    public function destroy(Campaign $campaign): RedirectResponse
    {
        $campaign->delete();

        return redirect()->route('campaigns.index')->with('success', 'Campaign deleted successfully!');
    }
}
