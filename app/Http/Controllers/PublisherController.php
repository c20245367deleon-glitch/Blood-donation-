<?php

namespace App\Http\Controllers;

use App\Models\Publisher;
use App\Services\PublisherService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublisherController extends Controller
{
    public function __construct(private PublisherService $publisherService)
    {
        //
    }

    public function index(): View
    {
        return view('index', [
            'publishers' => $this->publisherService->getAllPublishers(),
        ]);
    }

    public function create(): View
    {
        return view('create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
        ]);

        $this->publisherService->createPublisher($data);

        return redirect()->route('publishers.index')->with('success', 'Publisher created successfully.');
    }

    public function show(Publisher $publisher): View
    {
        return view('show', compact('publisher'));
    }

    public function edit(Publisher $publisher): View
    {
        return view('edit', compact('publisher'));
    }

    public function update(Request $request, Publisher $publisher): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
        ]);

        $this->publisherService->updatePublisher($publisher->id, $data);

        return redirect()->route('publishers.index')->with('success', 'Publisher updated successfully.');
    }

    public function destroy(Publisher $publisher): RedirectResponse
    {
        $this->publisherService->deletePublisher($publisher->id);

        return redirect()->route('publishers.index')->with('success', 'Publisher deleted successfully.');
    }
}
