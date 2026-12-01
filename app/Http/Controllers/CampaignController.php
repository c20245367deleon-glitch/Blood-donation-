<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCampaignRequest;
use App\Http\Requests\UpdateCampaignRequest;
use App\Models\Campaign;
use App\Services\BloodDonationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CampaignController extends Controller
{
    public function __construct(private readonly BloodDonationService $bloodDonationService)
    {
    }

    public function index(): View
    {
        $campaigns = $this->bloodDonationService->getPaginatedCampaigns();

        return view('campaigns.index', compact('campaigns'));
    }

    public function create(): View
    {
        return view('campaigns.create');
    }

    public function store(StoreCampaignRequest $request): RedirectResponse
    {
        $this->bloodDonationService->createCampaign($request->validated());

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

    public function update(UpdateCampaignRequest $request, Campaign $campaign): RedirectResponse
    {
        $this->bloodDonationService->updateCampaign($campaign, $request->validated());

        return redirect()->route('campaigns.index')->with('success', 'Campaign updated successfully!');
    }

    public function destroy(Campaign $campaign): RedirectResponse
    {
        $this->bloodDonationService->deleteCampaign($campaign);

        return redirect()->route('campaigns.index')->with('success', 'Campaign deleted successfully!');
    }
}
