<?php

namespace App\Http\Controllers;

use App\Models\Phlebotomist;
use App\Http\Requests\StorePhlebotomistRequest;
use App\Http\Requests\UpdatePhlebotomistRequest;
use App\Services\BloodDonationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PhlebotomistController extends Controller
{
    public function __construct(private readonly BloodDonationService $bloodDonationService)
    {
    }

    public function index(): View
    {
        $phlebotomists = Phlebotomist::query()->latest()->paginate(10);

        return view('phlebotomists.index', compact('phlebotomists'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('phlebotomists.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePhlebotomistRequest $request): RedirectResponse
    {
        $this->bloodDonationService->createPhlebotomist($request->validated());

        return redirect()->route('phlebotomists.index')->with('success', 'Phlebotomist created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Phlebotomist $phlebotomist): View
    {
        return view('phlebotomists.show', compact('phlebotomist'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Phlebotomist $phlebotomist): View
    {
        return view('phlebotomists.edit', compact('phlebotomist'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePhlebotomistRequest $request, Phlebotomist $phlebotomist): RedirectResponse
    {
        $this->bloodDonationService->updatePhlebotomist($phlebotomist, $request->validated());

        return redirect()->route('phlebotomists.index')->with('success', 'Phlebotomist updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Phlebotomist $phlebotomist): RedirectResponse
    {
        $this->bloodDonationService->deletePhlebotomist($phlebotomist);

        return redirect()->route('phlebotomists.index')->with('success', 'Phlebotomist deleted successfully!');
    }
}
