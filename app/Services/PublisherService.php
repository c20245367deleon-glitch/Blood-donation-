<?php

namespace App\Services;

class PublisherService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
}


<?php

namespace App\Services;

use App\Models\Publisher;

class PublisherService
{
    public function getAllPublishers()
    {
        return Publisher::latest()->get();
    }

    public function createPublisher(array $data)
    {
        return Publisher::create($data);
    }

    public function getPublisherById(int $id)
    {
        return Publisher::findOrFail($id);
    }

    public function updatePublisher(int $id, array $data)
    {
        $publisher = Publisher::findOrFail($id);
        $publisher->update($data);

        return $publisher;
    }

    public function deletePublisher(int $id)
    {
        $publisher = Publisher::findOrFail($id);

        return $publisher->delete();
    }
}
