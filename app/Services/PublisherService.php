<?php

namespace App\Services;

use App\Models\Publisher;
use Illuminate\Database\Eloquent\Collection;

class PublisherService
{
    public function getAllPublishers(): Collection
    {
        return Publisher::query()->latest()->get();
    }

    public function createPublisher(array $data): Publisher
    {
        return Publisher::query()->create($data);
    }

    public function getPublisherById(int $id): Publisher
    {
        return Publisher::query()->findOrFail($id);
    }

    public function updatePublisher(int $id, array $data): Publisher
    {
        $publisher = $this->getPublisherById($id);
        $publisher->update($data);

        return $publisher;
    }

    public function deletePublisher(int $id): bool
    {
        $publisher = $this->getPublisherById($id);

        return (bool) $publisher->delete();
    }
}
